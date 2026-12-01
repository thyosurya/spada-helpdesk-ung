<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ChatbotSession;
use App\Models\Faq;
use App\Models\SystemSetting;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\User;
use App\Services\ChatbotAnalyticsService;
use App\Services\OperationalHoursService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnalyticsAndConfigController extends Controller
{
    public function __construct(
        private readonly OperationalHoursService $operationalHoursService,
        private readonly ChatbotAnalyticsService $chatbotAnalyticsService,
    ) {}

    /**
     * KN-04: Endpoint publik/terautentikasi untuk melihat jam operasional layanan bantuan.
     */
    public function operationalStatus(): JsonResponse
    {
        $locale = app()->getLocale();

        return response()->json([
            'success' => true,
            'requirement_trace' => ['KN-04', 'KN-01', 'KN-06'],
            'data' => $this->operationalHoursService->getOperationalStatus($locale),
        ]);
    }

    /**
     * Tabel 2.23 & KN-05: Melihat dashboard analitik (identitas disamarkan).
     * Hanya diizinkan untuk peran: petugas_l1, admin_l2, pimpinan.
     * Seluruh identitas pelapor (NIM/NIDN, Nama) dan transkrip pesan aduan disamarkan (masked) sesuai KN-05 (Tabel 2.22).
     */
    public function dashboard(Request $request): JsonResponse
    {
        $locale = app()->getLocale();

        $allTickets = Ticket::query()->with(['category', 'reporter'])->latest()->get();

        $respondedTickets = $allTickets->filter(fn (Ticket $t) => $t->first_responded_at !== null);
        $avgFirstResponseMinutes = $respondedTickets->isNotEmpty()
            ? round($respondedTickets->avg(fn (Ticket $t) => $t->firstResponseMinutes() ?? 0), 2)
            : null;

        $urgentResponded = $respondedTickets->where('priority', Ticket::PRIORITY_URGENT);
        $urgentWithin15mCount = $urgentResponded->filter(fn (Ticket $t) => $t->isFirstResponseWithinTarget() === true)->count();
        $urgentComplianceRate = $urgentResponded->isNotEmpty()
            ? round(($urgentWithin15mCount / $urgentResponded->count()) * 100, 1)
            : 100.0;

        $byStatus = [
            Ticket::STATUS_SUBMITTED => $allTickets->where('status', Ticket::STATUS_SUBMITTED)->count(),
            Ticket::STATUS_IN_REVIEW => $allTickets->where('status', Ticket::STATUS_IN_REVIEW)->count(),
            Ticket::STATUS_IN_PROGRESS => $allTickets->where('status', Ticket::STATUS_IN_PROGRESS)->count(),
            Ticket::STATUS_RESOLVED => $allTickets->where('status', Ticket::STATUS_RESOLVED)->count(),
            Ticket::STATUS_CLOSED => $allTickets->where('status', Ticket::STATUS_CLOSED)->count(),
        ];

        $byPriority = [
            Ticket::PRIORITY_URGENT => $allTickets->where('priority', Ticket::PRIORITY_URGENT)->count(),
            Ticket::PRIORITY_HIGH => $allTickets->where('priority', Ticket::PRIORITY_HIGH)->count(),
            Ticket::PRIORITY_MEDIUM => $allTickets->where('priority', Ticket::PRIORITY_MEDIUM)->count(),
            Ticket::PRIORITY_LOW => $allTickets->where('priority', Ticket::PRIORITY_LOW)->count(),
        ];

        $byCategory = TicketCategory::query()
            ->withCount('tickets')
            ->orderByDesc('tickets_count')
            ->get()
            ->map(fn (TicketCategory $c) => [
                'category_slug' => $c->slug,
                'category_name' => $c->localizedName($locale),
                'tickets_count' => $c->tickets_count,
            ]);

        $totalChatSessions = ChatbotSession::query()->count();
        $handedOverSessions = ChatbotSession::query()->where('status', ChatbotSession::STATUS_HANDED_OVER)->count();
        $resolvedByBotSessions = ChatbotSession::query()->where('status', ChatbotSession::STATUS_RESOLVED_BY_BOT)->count();

        // KN-05: Identitas pelapor dan transkrip wajib disamarkan pada dashboard analitik!
        $anonymizedRecentTickets = $allTickets
            ->take(10)
            ->map(fn (Ticket $t) => $t->toAnonymizedArray($locale))
            ->values();

        $days = (int) $request->query('days', 7);
        $chatbotQueryTrends = $this->chatbotAnalyticsService->getQueryTrends($locale, $days);

        return response()->json([
            'success' => true,
            'requirement_trace' => ['Tabel-2.23', 'KN-05', 'KN-01', 'KF-03', 'KF-05', 'KF-06', 'KF-07'],
            'privacy_notice_kn05' => $locale === 'en'
                ? 'Reporter identities (NIM/NIDN, Full Name) and complaint message transcripts are anonymized in compliance with KN-05 & Table 2.23.'
                : 'Identitas pelapor (NIM/NIDN, Nama Lengkap) serta transkrip pesan aduan disamarkan sesuai KN-05 (Tabel 2.22 & Tabel 2.23).',
            'data' => [
                'summary' => [
                    'total_tickets' => $allTickets->count(),
                    'open_tickets' => $allTickets->whereIn('status', [
                        Ticket::STATUS_SUBMITTED,
                        Ticket::STATUS_IN_REVIEW,
                        Ticket::STATUS_IN_PROGRESS,
                    ])->count(),
                    'resolved_or_closed_tickets' => $allTickets->whereIn('status', [
                        Ticket::STATUS_RESOLVED,
                        Ticket::STATUS_CLOSED,
                    ])->count(),
                    'escalated_l2_tickets' => $allTickets->where('support_tier', 'L2')->count(),
                    'submitted_outside_work_hours' => $allTickets->where('submitted_outside_work_hours', true)->count(),
                ],
                'sla_performance_kn01' => [
                    'target_urgent_first_response_minutes' => (int) SystemSetting::getValue('urgent_first_response_target_minutes', 15),
                    'max_urgent_first_response_minutes' => (int) SystemSetting::getValue('urgent_first_response_max_minutes', 60),
                    'average_first_response_minutes' => $avgFirstResponseMinutes,
                    'urgent_within_15m_compliance_percent' => $urgentComplianceRate,
                ],
                'chatbot_metrics_kf05_kf06' => [
                    'total_sessions' => $totalChatSessions,
                    'resolved_by_bot_count' => $resolvedByBotSessions,
                    'handed_over_to_officer_count' => $handedOverSessions,
                    'total_published_faqs' => Faq::query()->where('is_published', true)->count(),
                ],
                'chatbot_query_trends' => $chatbotQueryTrends,
                'tickets_by_status' => $byStatus,
                'tickets_by_priority' => $byPriority,
                'tickets_by_category' => $byCategory,
                'anonymized_recent_tickets' => $anonymizedRecentTickets,
            ],
        ]);
    }

    /**
     * Riwayat interaksi mahasiswa/dosen dengan AI Chatbot beserta transkrip lengkap.
     * Khusus Petugas Helpdesk L1 & Admin L2 (canViewAllTickets / Tabel 2.23).
     */
    public function chatbotInteractions(Request $request): JsonResponse
    {
        $locale = app()->getLocale();
        $filters = $request->only(['search', 'keyword', 'status', 'feedback', 'role']);
        $result = $this->chatbotAnalyticsService->getStudentChatbotInteractions($filters, $locale);

        return response()->json([
            'success' => true,
            'requirement_trace' => ['KF-05', 'KF-06', 'KN-03', 'Tabel-2.23'],
            'data' => $result,
        ]);
    }

    /**
     * Tabel 2.23: Mengatur konfigurasi SLA dan sistem (Khusus Admin L2).
     */
    public function getSettings(): JsonResponse
    {
        $locale = app()->getLocale();
        $settings = SystemSetting::query()->orderBy('key')->get()->map(fn (SystemSetting $s) => [
            'key' => $s->key,
            'value' => SystemSetting::getValue($s->key),
            'type' => $s->type,
            'description' => $locale === 'en' ? ($s->description_en ?: $s->description_id) : $s->description_id,
            'updated_at' => $s->updated_at?->toIso8601String(),
        ]);

        return response()->json([
            'success' => true,
            'requirement_trace' => ['Tabel-2.23', 'KN-01', 'KN-03', 'KN-04', 'KN-05', 'KN-06'],
            'data' => $settings,
        ]);
    }

    /**
     * Tabel 2.23: Memperbarui konfigurasi SLA dan sistem (Khusus Admin L2).
     */
    public function updateSettings(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $locale = app()->getLocale();

        $validated = $request->validate([
            'urgent_first_response_target_minutes' => ['sometimes', 'integer', 'min:1', 'max:60'],
            'urgent_first_response_max_minutes' => ['sometimes', 'integer', 'min:15', 'max:240'],
            'chatbot_confidence_threshold' => ['sometimes', 'numeric', 'min:0.2', 'max:0.95'],
            'work_hours_start' => ['sometimes', 'string', 'regex:/^\d{2}:\d{2}$/'],
            'work_hours_end' => ['sometimes', 'string', 'regex:/^\d{2}:\d{2}$/'],
            'extended_hours_start' => ['sometimes', 'string', 'regex:/^\d{2}:\d{2}$/'],
            'extended_hours_end' => ['sometimes', 'string', 'regex:/^\d{2}:\d{2}$/'],
            'privacy_masking_enabled' => ['sometimes', 'boolean'],
            'default_locale' => ['sometimes', 'string', 'in:id,en'],
        ]);

        foreach ($validated as $key => $val) {
            SystemSetting::setValue($key, $val, $user->id);
        }

        return response()->json([
            'success' => true,
            'requirement_trace' => ['Tabel-2.23', 'KN-01', 'KN-03', 'KN-04'],
            'message' => $locale === 'en'
                ? 'System and SLA configurations updated successfully.'
                : 'Konfigurasi SLA dan sistem berhasil diperbarui.',
            'data' => $validated,
        ]);
    }
}
