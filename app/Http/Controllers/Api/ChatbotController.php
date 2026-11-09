<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ChatbotMessage;
use App\Models\ChatbotSession;
use App\Models\User;
use App\Services\ChatbotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChatbotController extends Controller
{
    public function __construct(
        private readonly ChatbotService $chatbotService,
    ) {}

    /**
     * Memulai atau melanjutkan sesi percakapan AI Chatbot (KF-05).
     */
    public function startSession(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $locale = app()->getLocale();

        $validated = $request->validate([
            'spada_page_context' => ['nullable', 'string', 'max:255'],
            'spada_course_name' => ['nullable', 'string', 'max:255'],
            'force_new' => ['nullable', 'boolean'],
        ]);

        $session = null;
        if (empty($validated['force_new'])) {
            $session = ChatbotSession::query()
                ->where('user_id', $user->id)
                ->where('status', ChatbotSession::STATUS_ACTIVE)
                ->latest()
                ->first();
        }

        if (! $session) {
            $session = ChatbotSession::query()->create([
                'session_uuid' => (string) Str::uuid(),
                'user_id' => $user->id,
                'spada_page_context' => $validated['spada_page_context'] ?? '/my/courses.php',
                'spada_course_name' => $validated['spada_course_name'] ?? 'SPADA UNG',
                'locale' => $locale,
                'status' => ChatbotSession::STATUS_ACTIVE,
            ]);

            $welcomeText = $locale === 'en'
                ? "Hello {$user->name}! I am the SPADA UNG AI Assistant (24/7). Ask me about assignment upload issues, grades not showing, password reset, online exams, or click 'Switch to Human Officer' anytime."
                : "Halo {$user->name}! Saya Asisten Cerdas AI SPADA UNG (Aktif 24 Jam). Silakan tanyakan kendala Anda (seperti gagal unggah tugas, nilai tidak tampil, lupa password, kuis/ujian daring) atau klik tombol 'Beralih ke Petugas' kapan saja.";

            ChatbotMessage::query()->create([
                'chatbot_session_id' => $session->id,
                'sender_type' => 'bot',
                'message_encrypted' => $welcomeText,
                'confidence_score' => 1.0,
                'suggest_handover' => false,
                'metadata' => ['source' => 'welcome_greeting'],
            ]);
        }

        return response()->json([
            'success' => true,
            'requirement_trace' => ['KF-05', 'KF-06', 'KN-04', 'KN-05', 'KN-06'],
            'data' => [
                'session_uuid' => $session->session_uuid,
                'status' => $session->status,
                'locale' => $session->locale,
                'spada_page_context' => $session->spada_page_context,
                'spada_course_name' => $session->spada_course_name,
                'messages' => $session->messages()->orderBy('created_at', 'asc')->get(),
            ],
        ], 201);
    }

    /**
     * Tabel 2.26 IPO KF-05 & KF-06:
     * Input: Pertanyaan pengguna dengan bahasa sehari-hari.
     * Proses: Pencocokan teks dengan basis FAQ dan pengecekan tingkat keyakinan jawaban.
     * Output: Langkah penyelesaian, atau opsi alih ke formulir tiket petugas bila tidak yakin.
     */
    public function sendMessage(Request $request, string $sessionUuid): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $locale = app()->getLocale();

        $session = ChatbotSession::query()
            ->where('session_uuid', $sessionUuid)
            ->first();

        if (! $session) {
            $session = ChatbotSession::query()->create([
                'session_uuid' => $sessionUuid,
                'user_id' => $user->id,
                'spada_page_context' => '/my/courses.php',
                'spada_course_name' => 'SPADA UNG',
                'locale' => $locale,
                'status' => ChatbotSession::STATUS_ACTIVE,
            ]);
        }

        if ($session->user_id !== $user->id && ! $user->canViewAllTickets()) {
            return response()->json([
                'success' => false,
                'message' => $locale === 'en'
                    ? 'Forbidden: You may only access your own chat session.'
                    : 'Akses ditolak: Anda hanya dapat mengakses sesi obrolan milik sendiri.',
            ], 403);
        }

        if ($session->status !== ChatbotSession::STATUS_ACTIVE) {
            $session->update(['status' => ChatbotSession::STATUS_ACTIVE]);
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'min:1', 'max:2000'],
        ]);

        $result = $this->chatbotService->processUserMessage($session, $validated['message'], $locale);

        return response()->json([
            'success' => true,
            'requirement_trace' => ['KF-05', 'KF-06', 'KN-03', 'KN-05', 'KN-06'],
            'data' => [
                'session_uuid' => $session->session_uuid,
                'user_message' => [
                    'id' => $result['user_message']->id,
                    'sender_type' => 'user',
                    'message' => $result['user_message']->message,
                    'created_at' => $result['user_message']->created_at?->toIso8601String(),
                ],
                'bot_reply' => [
                    'id' => $result['bot_message']->id,
                    'sender_type' => 'bot',
                    'message' => $result['bot_message']->message,
                    'steps' => $result['steps'],
                    'confidence_score' => $result['confidence_score'],
                    'confidence_threshold' => $result['confidence_threshold'],
                    'suggest_handover' => $result['suggest_handover'],
                    'handover_button_label' => $result['handover_button_label'],
                    'matched_faq' => $result['matched_faq'],
                    'candidate_faqs' => $result['candidate_faqs'],
                    'created_at' => $result['bot_message']->created_at?->toIso8601String(),
                ],
            ],
        ]);
    }

    /**
     * Tabel 2.26 IPO KF-06 & KF-07:
     * Alih ke petugas manusia bila chatbot gagal menjawab atau pengguna menekan tombol beralih ke petugas.
     */
    public function handoverToOfficer(Request $request, string $sessionUuid): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $locale = app()->getLocale();

        $session = ChatbotSession::query()
            ->where('session_uuid', $sessionUuid)
            ->firstOrFail();

        if ($session->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => $locale === 'en'
                    ? 'Forbidden: You may only escalate your own chat session.'
                    : 'Akses ditolak: Anda hanya dapat mengalihkan sesi percakapan milik sendiri.',
            ], 403);
        }

        if ($session->status === ChatbotSession::STATUS_HANDED_OVER && $session->escalatedTicket) {
            return response()->json([
                'success' => true,
                'message' => $locale === 'en'
                    ? 'Chat session was already handed over to a human officer.'
                    : 'Sesi percakapan ini sudah dialihkan menjadi tiket petugas.',
                'data' => [
                    'ticket' => $session->escalatedTicket->load(['category', 'statusHistories']),
                ],
            ]);
        }

        $validated = $request->validate([
            'subject' => ['nullable', 'string', 'max:180'],
            'additional_description' => ['nullable', 'string', 'max:3000'],
            'category_id' => ['nullable', 'integer', 'exists:ticket_categories,id'],
        ]);

        $ticket = $this->chatbotService->handoverToTicket(
            $session,
            $user,
            $validated['subject'] ?? null,
            $validated['additional_description'] ?? null,
            $validated['category_id'] ?? null
        );

        return response()->json([
            'success' => true,
            'requirement_trace' => ['KF-06', 'KF-07', 'KF-03', 'KF-04', 'KN-01'],
            'message' => $locale === 'en'
                ? "Conversation handed over to Human Helpdesk Officer. Ticket {$ticket->ticket_number} created with priority ".strtoupper($ticket->priority).'.'
                : "Percakapan berhasil dialihkan ke Petugas Manusia (KF-06). Tiket {$ticket->ticket_number} telah dibuat dengan prioritas ".strtoupper($ticket->priority).'.',
            'data' => [
                'session_uuid' => $session->session_uuid,
                'session_status' => $session->status,
                'ticket' => [
                    'id' => $ticket->id,
                    'ticket_number' => $ticket->ticket_number,
                    'subject' => $ticket->subject,
                    'description' => $ticket->description,
                    'category' => $ticket->category?->toLocalizedArray($locale),
                    'priority' => $ticket->priority,
                    'priority_reason' => $ticket->priority_reason,
                    'auto_classified' => $ticket->auto_classified,
                    'status' => $ticket->status,
                    'support_tier' => $ticket->support_tier,
                    'first_response_due_at' => $ticket->first_response_due_at?->toIso8601String(),
                    'first_response_max_due_at' => $ticket->first_response_max_due_at?->toIso8601String(),
                    'created_at' => $ticket->created_at?->toIso8601String(),
                ],
            ],
        ], 201);
    }

    /**
     * KN-03: Umpan balik pengguna terhadap akurasi jawaban Chatbot.
     */
    public function feedback(Request $request, int $messageId): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $locale = app()->getLocale();

        $botMessage = ChatbotMessage::query()->with(['session', 'matchedFaq'])->findOrFail($messageId);

        if ($botMessage->session->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => $locale === 'en' ? 'Forbidden.' : 'Akses ditolak.',
            ], 403);
        }

        $validated = $request->validate([
            'is_helpful' => ['required', 'boolean'],
        ]);

        $botMessage->update([
            'is_helpful' => $validated['is_helpful'],
        ]);

        if ($botMessage->matchedFaq) {
            if ($validated['is_helpful']) {
                $botMessage->matchedFaq->increment('helpful_count');
                $botMessage->session->update(['status' => ChatbotSession::STATUS_RESOLVED_BY_BOT]);
            } else {
                $botMessage->matchedFaq->increment('not_helpful_count');
            }
        }

        return response()->json([
            'success' => true,
            'requirement_trace' => ['KN-03', 'KF-05', 'KF-06'],
            'message' => $validated['is_helpful']
                ? ($locale === 'en' ? 'Thank you! Glad the solution was accurate and helpful.' : 'Terima kasih! Senang solusi kami akurat dan membantu Anda.')
                : ($locale === 'en' ? 'We apologize. Would you like to switch to a Human Officer?' : 'Mohon maaf bila belum membantu. Silakan tekan tombol Beralih ke Petugas agar dibantu langsung.'),
            'data' => [
                'message_id' => $botMessage->id,
                'is_helpful' => $botMessage->is_helpful,
                'suggest_handover' => ! $validated['is_helpful'],
            ],
        ]);
    }

    /**
     * Mengambil riwayat pesan pada sesi chatbot (dilindungi KN-05).
     */
    public function showSession(Request $request, string $sessionUuid): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $session = ChatbotSession::query()
            ->with(['messages', 'escalatedTicket'])
            ->where('session_uuid', $sessionUuid)
            ->firstOrFail();

        if ($session->user_id !== $user->id && ! $user->canViewAllTickets()) {
            return response()->json([
                'success' => false,
                'message' => app()->getLocale() === 'en'
                    ? 'Forbidden: Transcript protected by KN-05.'
                    : 'Akses ditolak: Transkrip obrolan dilindungi sesuai KN-05.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $session,
        ]);
    }
}

