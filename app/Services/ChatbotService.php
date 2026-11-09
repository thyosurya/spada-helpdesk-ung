<?php

namespace App\Services;

use App\Models\ChatbotMessage;
use App\Models\ChatbotSession;
use App\Models\Faq;
use App\Models\SystemSetting;
use App\Models\Ticket;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class ChatbotService
{
    private const HANDOVER_INTENT_KEYWORDS = [
        'hubungi petugas', 'bicara dengan petugas', 'petugas manusia', 'admin manusia',
        'alih ke petugas', 'buat tiket', 'lapor petugas', 'operator', 'customer service',
        'tidak membantu', 'belum selesai', 'masih gagal', 'talk to human', 'human agent',
        'speak to officer', 'live agent', 'escalate', 'create ticket', 'not working',
    ];

    public function __construct(
        private readonly TicketClassificationService $classificationService,
        private readonly TicketNotificationService $notificationService,
        private readonly OperationalHoursService $operationalHoursService,
    ) {}

    /**
     * Tabel 2.26 IPO KF-05 & KF-06 + KN-03:
     * Input: Pertanyaan pengguna dengan bahasa sehari-hari.
     * Proses: Pencocokan teks dengan basis FAQ dan pengecekan tingkat keyakinan jawaban.
     * Output: Langkah penyelesaian, atau rekomendasi alih ke formulir tiket petugas bila tidak yakin.
     */
    public function processUserMessage(ChatbotSession $session, string $userText, ?string $locale = null): array
    {
        $locale = $locale ?: ($session->locale ?: 'id');
        $cleanText = trim($userText);
        $lowerText = mb_strtolower($cleanText);

        // 1. Simpan pesan pengguna (terenkripsi sesuai KN-05)
        $userMessage = ChatbotMessage::query()->create([
            'chatbot_session_id' => $session->id,
            'sender_type' => 'user',
            'message_encrypted' => $cleanText,
            'metadata' => [
                'locale' => $locale,
            ],
        ]);

        // 2. Cek apakah pengguna langsung meminta bicara dengan petugas manusia (KF-06 / Q29)
        $explicitHandover = $this->detectExplicitHandoverIntent($lowerText);

        // 3. Cari kecocokan di basis pengetahuan FAQ (KF-05 & KN-03)
        $faqMatch = $this->matchBestFaq($lowerText, $locale);
        $threshold = (float) SystemSetting::getValue('chatbot_confidence_threshold', 0.55);

        $bestFaq = $faqMatch['best_faq'];
        $confidence = $faqMatch['confidence'];
        $relatedFaqs = $faqMatch['candidates'];

        $suggestHandover = $explicitHandover || ($confidence < $threshold);

        if ($explicitHandover) {
            $botReplyText = $locale === 'en'
                ? 'Understood. You requested to speak directly with a human Helpdesk officer. Please click the "Switch to Human Officer (Create Ticket)" button or confirm handover so your issue is immediately forwarded to our L1 Helpdesk officer.'
                : 'Baik, Anda meminta untuk terhubung langsung dengan petugas manusia. Silakan gunakan fitur "Beralih ke Petugas (Buat Tiket)" agar keluhan Anda segera diteruskan ke Petugas Helpdesk L1.';
            $steps = [];
            $source = 'handover_intent';
        } elseif ($bestFaq && $confidence >= $threshold) {
            $bestFaq->increment('view_count');

            $baseAnswer = $bestFaq->localizedAnswer($locale);
            $steps = $bestFaq->localizedSteps($locale);
            $source = 'faq_verified_hybrid';

            // Opsional: pengayaan dengan Gemini API jika dikonfigurasi di .env tanpa mengurangi akurasi KN-03
            $enhancedAnswer = $this->maybeEnhanceWithGemini($cleanText, $baseAnswer, $steps, $locale);
            if ($enhancedAnswer) {
                $botReplyText = $enhancedAnswer;
                $source = 'faq_verified_gemini_hybrid';
            } else {
                $botReplyText = $baseAnswer;
            }
        } else {
            $openAiReply = $this->answerOpenQuestionWithAi($cleanText, $locale);
            if ($openAiReply) {
                $botReplyText = $openAiReply;
                $steps = [];
                $source = 'gemini_open_assistant';
            } else {
                $botReplyText = $locale === 'en'
                    ? 'I am not sufficiently confident to provide an exact solution for your specific issue. To avoid inaccurate instructions, I recommend switching to a Human Helpdesk Officer so your report can be handled directly.'
                    : 'Maaf, saya belum memiliki informasi yang cukup spesifik untuk menjawab kendala tersebut secara akurat. Silakan gunakan tombol "Hubungi Petugas" di bawah agar laporan Anda segera ditangani langsung oleh Petugas Helpdesk SPADA.';
                $steps = [];
                $source = 'low_confidence_fallback';
            }
        }

        $botMessage = ChatbotMessage::query()->create([
            'chatbot_session_id' => $session->id,
            'sender_type' => 'bot',
            'message_encrypted' => $botReplyText,
            'matched_faq_id' => ($bestFaq && ! $explicitHandover && $confidence >= $threshold) ? $bestFaq->id : null,
            'confidence_score' => $confidence,
            'suggest_handover' => $suggestHandover,
            'metadata' => [
                'source' => $source,
                'confidence_threshold' => $threshold,
                'explicit_handover_requested' => $explicitHandover,
                'steps' => $steps,
                'matched_faq_slug' => $bestFaq?->slug,
                'candidate_faqs' => array_map(fn (Faq $f) => [
                    'id' => $f->id,
                    'slug' => $f->slug,
                    'question' => $f->localizedQuestion($locale),
                ], $relatedFaqs),
            ],
        ]);

        $session->update([
            'locale' => $locale,
            'last_confidence_score' => $confidence,
        ]);

        return [
            'session' => $session->fresh(),
            'user_message' => $userMessage,
            'bot_message' => $botMessage,
            'matched_faq' => ($bestFaq && $confidence >= $threshold) ? $bestFaq->toLocalizedArray($locale) : null,
            'confidence_score' => $confidence,
            'confidence_threshold' => $threshold,
            'suggest_handover' => $suggestHandover,
            'handover_button_label' => $locale === 'en'
                ? 'Switch to Human Officer (Create Ticket)'
                : 'Beralih ke Petugas Manusia (Buat Tiket)',
            'steps' => $steps,
            'candidate_faqs' => array_map(fn (Faq $f) => $f->toLocalizedArray($locale), $relatedFaqs),
        ];
    }

    /**
     * KF-06: Alih ke petugas manusia bila chatbot gagal menjawab / pengguna menekan tombol alih.
     * Otomatis menjalankan klasifikasi kategori & prioritas (KF-07), membuat tiket (KF-03),
     * dan mengirim notifikasi pembuatan tiket (KF-04).
     */
    public function handoverToTicket(
        ChatbotSession $session,
        User $user,
        ?string $customSubject = null,
        ?string $additionalDescription = null,
        ?int $categoryId = null
    ): Ticket {
        $userMessages = $session->messages()
            ->where('sender_type', 'user')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(fn (ChatbotMessage $m) => $m->message)
            ->implode("\n- ");

        $subject = $customSubject ?: ($session->messages()->where('sender_type', 'user')->latest()->first()?->message ?? 'Laporan Eskalasi dari Chatbot SPADA');
        $subject = mb_strlen($subject) > 120 ? mb_substr($subject, 0, 117).'...' : $subject;

        $compiledDescription = trim(
            ($additionalDescription ? $additionalDescription."\n\n" : '')
            ."--- Ringkasan Riwayat Percakapan Asisten Virtual ---\n- "
            .($userMessages ?: $subject)
        );

        $now = Carbon::now();
        $classification = $this->classificationService->classify(
            $subject,
            $compiledDescription,
            $categoryId,
            $now
        );

        $isOutsideWorkHours = ! $this->operationalHoursService->isFormalWorkHours($now);

        $ticket = Ticket::query()->create([
            'ticket_number' => $this->generateTicketNumber($now),
            'reporter_id' => $user->id,
            'ticket_category_id' => $classification['ticket_category_id'],
            'chatbot_session_id' => $session->id,
            'subject' => $subject,
            'description_encrypted' => $compiledDescription,
            'spada_course_context' => $session->spada_course_name ?: $session->spada_page_context,
            'priority' => $classification['priority'],
            'priority_reason' => $classification['priority_reason'].' (Eskalasi Asisten Virtual)',
            'auto_classified' => $classification['auto_classified'],
            'classification_confidence' => $classification['classification_confidence'],
            'matched_keywords' => $classification['matched_keywords'],
            'status' => Ticket::STATUS_SUBMITTED,
            'support_tier' => 'L1',
            'first_response_due_at' => $classification['first_response_due_at'],
            'first_response_max_due_at' => $classification['first_response_max_due_at'],
            'submitted_outside_work_hours' => $isOutsideWorkHours,
        ]);

        $session->update([
            'status' => ChatbotSession::STATUS_HANDED_OVER,
            'escalated_ticket_id' => $ticket->id,
            'handed_over_at' => $now,
        ]);

        $this->notificationService->recordStatusChangeAndNotify(
            $ticket,
            $user,
            null,
            Ticket::STATUS_SUBMITTED,
            'Tiket dibuat otomatis melalui pengalihan percakapan Asisten Virtual ke petugas Helpdesk.',
            'ticket_created'
        );

        return $ticket->load(['category', 'reporter', 'statusHistories']);
    }

    public function generateTicketNumber(?Carbon $now = null): string
    {
        $now = $now ?: Carbon::now();
        $year = $now->format('Y');
        $count = Ticket::query()->whereYear('created_at', $year)->count() + 1;

        do {
            $candidate = sprintf('SPD-%s-%04d', $year, $count);
            $exists = Ticket::query()->where('ticket_number', $candidate)->exists();
            $count++;
        } while ($exists);

        return $candidate;
    }

    private function detectExplicitHandoverIntent(string $lowerText): bool
    {
        foreach (self::HANDOVER_INTENT_KEYWORDS as $phrase) {
            if (str_contains($lowerText, $phrase)) {
                return true;
            }
        }

        return false;
    }

    private function matchBestFaq(string $lowerText, string $locale): array
    {
        $faqs = Faq::query()->with('category')->where('is_published', true)->get();
        $scored = [];

        $queryTokens = array_values(array_filter(
            preg_split('/[^a-z0-9]+/i', $lowerText) ?: [],
            fn (string $t) => mb_strlen($t) >= 3
        ));

        foreach ($faqs as $faq) {
            $keywords = array_unique(array_merge(
                $faq->keywords_id ?? [],
                $faq->keywords_en ?? []
            ));

            $rawScore = 0.0;
            $matchedCount = 0;

            foreach ($keywords as $kw) {
                $normKw = mb_strtolower(trim((string) $kw));
                if ($normKw === '') {
                    continue;
                }

                if (str_contains($lowerText, $normKw)) {
                    $matchedCount++;
                    $rawScore += str_word_count($normKw) > 1 ? 0.38 : 0.24;
                }
            }

            $questionText = mb_strtolower($faq->question_id.' '.$faq->question_en);
            foreach ($queryTokens as $token) {
                if (str_contains($questionText, $token)) {
                    $rawScore += 0.10;
                }
            }

            if ($rawScore > 0) {
                $confidence = min(0.97, round(0.35 + $rawScore, 4));
                $scored[] = [
                    'faq' => $faq,
                    'confidence' => $confidence,
                    'matched_count' => $matchedCount,
                ];
            }
        }

        usort($scored, fn (array $a, array $b) => $b['confidence'] <=> $a['confidence']);

        $best = $scored[0] ?? null;
        $candidates = array_slice(array_map(fn (array $item) => $item['faq'], $scored), 0, 3);

        return [
            'best_faq' => $best ? $best['faq'] : null,
            'confidence' => $best ? $best['confidence'] : 0.15,
            'candidates' => $candidates,
        ];
    }

    /**
     * Opsional: Integrasi LLM Eksternal (Google Gemini API atau Groq API) apabila API Key diatur di .env.
     * Tetap berpedoman pada fakta FAQ resmi agar solusi akurat dan tidak mengarang (hallucination-free).
     */
    private function maybeEnhanceWithGemini(string $userQuestion, string $verifiedAnswer, array $steps, string $locale): ?string
    {
        if (app()->environment('testing')) {
            return null;
        }

        $stepsText = implode("\n", array_map(fn ($s, $i) => ($i + 1).". {$s}", $steps, array_keys($steps)));
        $prompt = $locale === 'en'
            ? "You are the official SPADA UNG Helpdesk Virtual Assistant. Answer the user's question concisely and politely in 2-3 sentences using ONLY the verified FAQ fact below. Do not invent facts.\n\nUser Question: {$userQuestion}\nVerified Fact: {$verifiedAnswer}\nSteps:\n{$stepsText}"
            : "Anda adalah Asisten Virtual Resmi Helpdesk SPADA Universitas Negeri Gorontalo. Jawab pertanyaan pengguna dengan ramah, ringkas (2-3 kalimat), dan jelas HANYA berdasarkan fakta panduan terverifikasi di bawah ini. Jangan mengarang informasi di luar panduan.\n\nPertanyaan Pengguna: {$userQuestion}\nFakta Panduan: {$verifiedAnswer}\nLangkah Penyelesaian:\n{$stepsText}";

        return $this->callExternalLlm($prompt);
    }

    /**
     * Menjawab sapaan atau pertanyaan terbuka seputar SPADA UNG menggunakan pengetahuan seluruh katalog FAQ.
     */
    private function answerOpenQuestionWithAi(string $userQuestion, string $locale): ?string
    {
        if (app()->environment('testing')) {
            return null;
        }

        $faqs = Faq::query()->where('is_published', true)->get();
        $faqDigest = $faqs->map(function (Faq $f) use ($locale) {
            return '- Q: '.$f->localizedQuestion($locale)."\n  A: ".$f->localizedAnswer($locale);
        })->implode("\n");

        $prompt = $locale === 'en'
            ? "You are the official SPADA UNG (Universitas Negeri Gorontalo Online Learning System) Helpdesk Virtual Assistant.\n"
              ."Official SPADA UNG Knowledge Base:\n{$faqDigest}\n\n"
              ."User message: \"{$userQuestion}\"\n\n"
              ."Instructions:\n"
              ."1. If the user is greeting you (e.g. hi, hello, hai, halo), greet them back warmly and mention what SPADA topics you can help with (assignment uploads, grades, password reset, online exams, course enrollment).\n"
              ."2. If the user asks a technical question not strictly in the FAQ above, provide practical, safe initial troubleshooting advice for Moodle/SPADA in 2-4 sentences, and politely remind them they can click the 'Contact Officer' button below if the issue persists so our UPA TIK Helpdesk team can check their account/server."
            : "Anda adalah Asisten Virtual Resmi Pusat Bantuan SPADA Universitas Negeri Gorontalo (Sistem Pembelajaran Daring berbasis Moodle yang dikelola UPA TIK UNG).\n"
              ."Basis Pengetahuan Resmi SPADA UNG:\n{$faqDigest}\n\n"
              ."Pesan pengguna: \"{$userQuestion}\"\n\n"
              ."Instruksi:\n"
              ."1. Jika pengguna menyapa (seperti hai, halo, pagi, tes), balas sapaan dengan ramah dan sebutkan topik bantuan SPADA yang siap Anda bantu (unggah tugas, nilai/gradebook, reset kata sandi, kuis/ujian daring, atau sinkronisasi kelas).\n"
              ."2. Jika pengguna menanyakan kendala teknis umum (misalnya website lambat, error server, atau masalah khusus lainnya), berikan saran penanganan awal yang logis dan aman dalam 2-4 kalimat yang rapi, lalu arahkan pengguna bahwa mereka juga dapat menekan tombol 'Hubungi Petugas' di bawah apabila butuh pengecekan langsung oleh tim Helpdesk UPA TIK.";

        return $this->callExternalLlm($prompt);
    }

    private function callExternalLlm(string $prompt): ?string
    {
        $geminiKey = env('GEMINI_API_KEY');
        $groqKey = env('GROQ_API_KEY');

        if (empty($geminiKey) && empty($groqKey)) {
            return null;
        }

        // 1. Prioritas Pertama: Google Gemini API
        if (! empty($geminiKey)) {
            $model = env('GEMINI_MODEL', 'gemini-3-flash-preview');
            $endpoints = [
                "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$geminiKey}",
                "https://generativelanguage.googleapis.com/v1beta/models/gemini-3.1-flash-lite-preview:generateContent?key={$geminiKey}",
            ];

            foreach ($endpoints as $endpointUrl) {
                try {
                    $http = app()->environment('local', 'testing')
                        ? Http::withoutVerifying()->timeout(8)
                        : Http::timeout(8);

                    $response = $http->post(
                        $endpointUrl,
                        [
                            'contents' => [
                                [
                                    'role' => 'user',
                                    'parts' => [['text' => $prompt]],
                                ],
                            ],
                        ]
                    );

                    if ($response->successful()) {
                        $text = $response->json('candidates.0.content.parts.0.text');
                        if (! empty($text)) {
                            return trim($text);
                        }
                    }
                } catch (\Throwable) {
                    // Coba endpoint berikutnya
                }
            }
        }

        // 2. Alternatif Kedua: Groq Cloud API (Llama 3.3 70B)
        if (! empty($groqKey)) {
            try {
                $groqModel = env('GROQ_MODEL', 'llama-3.3-70b-versatile');
                $http = app()->environment('local', 'testing')
                    ? Http::withoutVerifying()->timeout(6)
                    : Http::timeout(6);

                $response = $http
                    ->withToken($groqKey)
                    ->post('https://api.groq.com/openai/v1/chat/completions', [
                        'model' => $groqModel,
                        'messages' => [
                            ['role' => 'user', 'content' => $prompt],
                        ],
                        'temperature' => 0.2,
                        'max_tokens' => 280,
                    ]);

                if ($response->successful()) {
                    $text = $response->json('choices.0.message.content');
                    if (! empty($text)) {
                        return trim($text);
                    }
                }
            } catch (\Throwable) {
                // Fallback ke jawaban FAQ terverifikasi jika koneksi eksternal gagal
            }
        }

        return null;
    }
}

