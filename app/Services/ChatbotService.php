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
            // KN-03 & KF-06: Jangan mengarang jawaban jika di bawah ambang keyakinan!
            $botReplyText = $locale === 'en'
                ? 'I am not sufficiently confident to provide an exact solution for your specific issue (Confidence: '.round($confidence * 100).'%). To avoid inaccurate instructions (KN-03), I recommend switching to a Human Helpdesk Officer so your report can be handled directly.'
                : 'Maaf, saya belum memiliki tingkat keyakinan yang cukup untuk menjawab kendala spesifik tersebut secara akurat (Tingkat Keyakinan: '.round($confidence * 100).'%). Demi menjaga keakuratan solusi (KN-03), silakan klik tombol "Beralih ke Petugas" agar laporan Anda ditangani langsung oleh Petugas Helpdesk SPADA.';
            $steps = [];
            $source = 'low_confidence_fallback';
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
            ."--- Ringkasan Riwayat Percakapan Chatbot (KF-06) ---\n- "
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
            'priority_reason' => $classification['priority_reason'].' (Eskalasi Chatbot KF-06)',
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
            'Tiket dibuat otomatis melalui alih percakapan AI Chatbot ke petugas manusia (KF-06).',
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
     * Opsional: Integrasi Gemini API apabila GEMINI_API_KEY diatur di .env.
     * Tetap berpedoman pada fakta FAQ resmi agar sesuai dengan KN-03 (akurasi).
     */
    private function maybeEnhanceWithGemini(string $userQuestion, string $verifiedAnswer, array $steps, string $locale): ?string
    {
        $apiKey = env('GEMINI_API_KEY');
        if (empty($apiKey)) {
            return null;
        }

        try {
            $stepsText = implode("\n", array_map(fn ($s, $i) => ($i + 1).". {$s}", $steps, array_keys($steps)));
            $prompt = $locale === 'en'
                ? "You are the official SPADA UNG Helpdesk AI Assistant. Answer the student's question strictly using ONLY the verified FAQ fact below. Do not invent facts.\n\nStudent Question: {$userQuestion}\nVerified Answer: {$verifiedAnswer}\nSteps:\n{$stepsText}"
                : "Anda adalah Asisten Cerdas Resmi Helpdesk SPADA UNG. Jawab pertanyaan pengguna dengan ramah dan jelas HANYA berdasarkan fakta FAQ terverifikasi di bawah ini. Jangan mengarang fakta di luar panduan.\n\nPertanyaan: {$userQuestion}\nFakta Solusi: {$verifiedAnswer}\nLangkah-langkah:\n{$stepsText}";

            $response = Http::timeout(5)->post(
                "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key={$apiKey}",
                [
                    'contents' => [
                        ['parts' => [['text' => $prompt]]],
                    ],
                ]
            );

            if ($response->successful()) {
                return $response->json('candidates.0.content.parts.0.text');
            }
        } catch (\Throwable) {
            // Fallback ke jawaban FAQ terverifikasi jika koneksi eksternal gagal
        }

        return null;
    }
}

