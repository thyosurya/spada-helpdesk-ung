<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ChatbotSession;
use App\Models\Faq;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\User;
use App\Services\OperationalHoursService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WidgetController extends Controller
{
    public function __construct(
        private readonly OperationalHoursService $operationalHoursService,
    ) {}

    /**
     * Tabel 2.26 IPO KF-01 (Widget bantuan di dalam halaman SPADA):
     * Input: Klik pengguna pada widget di halaman SPADA (membawa konteks halaman/mata kuliah).
     * Proses: Membuka layanan bantuan dengan identitas pengguna yang sedang login.
     * Output: Halaman/data bantuan terpadu tanpa keluar dari SPADA.
     */
    public function openWidget(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $locale = app()->getLocale();

        $validated = $request->validate([
            'spada_page_context' => ['nullable', 'string', 'max:255'],
            'spada_course_name' => ['nullable', 'string', 'max:255'],
        ]);

        $pageContext = $validated['spada_page_context'] ?? '/my/courses.php';
        $courseName = $validated['spada_course_name'] ?? 'Implementasi dan Pengujian Perangkat Lunak (IPPL)';

        // Buat atau lanjutkan sesi chatbot aktif jika peran diizinkan (Tabel 2.23)
        $activeChatSession = null;
        if ($user->canUseChatbotAndCreateTicket()) {
            $activeChatSession = ChatbotSession::query()
                ->where('user_id', $user->id)
                ->where('status', ChatbotSession::STATUS_ACTIVE)
                ->latest()
                ->first();

            if (! $activeChatSession) {
                $activeChatSession = ChatbotSession::query()->create([
                    'session_uuid' => (string) Str::uuid(),
                    'user_id' => $user->id,
                    'spada_page_context' => $pageContext,
                    'spada_course_name' => $courseName,
                    'locale' => $locale,
                    'status' => ChatbotSession::STATUS_ACTIVE,
                ]);
            } else {
                $activeChatSession->update([
                    'spada_page_context' => $pageContext,
                    'spada_course_name' => $courseName,
                    'locale' => $locale,
                ]);
            }
        }

        // Ambil ringkasan tiket milik pengguna (KF-03)
        $myTickets = $user->canViewOwnTickets()
            ? Ticket::query()
                ->with('category')
                ->where('reporter_id', $user->id)
                ->latest()
                ->limit(5)
                ->get()
                ->map(fn (Ticket $t) => [
                    'id' => $t->id,
                    'ticket_number' => $t->ticket_number,
                    'subject' => $t->subject,
                    'category' => $t->category?->localizedName($locale),
                    'priority' => $t->priority,
                    'status' => $t->status,
                    'support_tier' => $t->support_tier,
                    'created_at' => $t->created_at?->toIso8601String(),
                ])
            : [];

        // Ambil notifikasi terbaru yang belum dibaca (KF-04)
        $unreadNotifications = $user->ticketNotifications()
            ->with('ticket:id,ticket_number')
            ->where('is_read', false)
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn ($n) => $n->toLocalizedArray($locale));

        // Ambil daftar kategori & FAQ populer sesuai kendala Q6 (KF-05)
        $categories = TicketCategory::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get()
            ->map(fn (TicketCategory $c) => $c->toLocalizedArray($locale));

        $topFaqs = Faq::query()
            ->with('category')
            ->where('is_published', true)
            ->orderByDesc('view_count')
            ->orderBy('id')
            ->limit(6)
            ->get()
            ->map(fn (Faq $f) => $f->toLocalizedArray($locale));

        return response()->json([
            'success' => true,
            'requirement_trace' => ['KF-01', 'KF-03', 'KF-04', 'KF-05', 'KN-04', 'KN-06', 'KN-07'],
            'message' => $locale === 'en'
                ? 'SPADA Helpdesk Widget initialized without leaving SPADA page (KF-01).'
                : 'Widget Bantuan SPADA berhasil dibuka menggunakan identitas sesi pengguna tanpa keluar dari halaman SPADA (KF-01).',
            'data' => [
                'spada_session_user' => [
                    'id' => $user->id,
                    'identity_number' => $user->identity_number,
                    'name' => $user->name,
                    'role' => $user->role,
                    'faculty' => $user->faculty,
                    'study_program' => $user->study_program,
                    'locale' => $locale,
                ],
                'spada_context' => [
                    'page_url' => $pageContext,
                    'course_name' => $courseName,
                    'embedded_in_spada' => true,
                ],
                'operational_status' => $this->operationalHoursService->getOperationalStatus($locale),
                'active_chatbot_session' => $activeChatSession ? [
                    'session_uuid' => $activeChatSession->session_uuid,
                    'status' => $activeChatSession->status,
                    'messages_count' => $activeChatSession->messages()->count(),
                ] : null,
                'recent_tickets' => $myTickets,
                'unread_notifications_count' => $user->ticketNotifications()->where('is_read', false)->count(),
                'unread_notifications' => $unreadNotifications,
                'categories' => $categories,
                'popular_faqs' => $topFaqs,
            ],
        ]);
    }
}

