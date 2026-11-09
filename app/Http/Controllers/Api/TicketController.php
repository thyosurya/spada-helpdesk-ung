<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketReply;
use App\Models\User;
use App\Services\OperationalHoursService;
use App\Services\TicketClassificationService;
use App\Services\TicketNotificationService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function __construct(
        private readonly TicketClassificationService $classificationService,
        private readonly TicketNotificationService $notificationService,
        private readonly OperationalHoursService $operationalHoursService,
    ) {}

    /**
     * Simulasi / Preview IPO KF-07 (Pengelompokan kategori dan prioritas laporan otomatis)
     * tanpa harus menyimpan tiket terlebih dahulu.
     */
    public function previewClassification(Request $request): JsonResponse
    {
        $locale = app()->getLocale();
        $validated = $request->validate([
            'subject' => ['required', 'string', 'min:3', 'max:180'],
            'description' => ['required', 'string', 'min:5', 'max:5000'],
            'category_id' => ['nullable', 'integer', 'exists:ticket_categories,id'],
        ]);

        $result = $this->classificationService->classify(
            $validated['subject'],
            $validated['description'],
            $validated['category_id'] ?? null
        );

        return response()->json([
            'success' => true,
            'requirement_trace' => ['KF-07', 'KN-01'],
            'data' => [
                'detected_category' => $result['category']?->toLocalizedArray($locale),
                'priority' => $result['priority'],
                'priority_reason' => $result['priority_reason'],
                'auto_classified' => $result['auto_classified'],
                'classification_confidence' => $result['classification_confidence'],
                'matched_keywords' => $result['matched_keywords'],
                'sla_target_minutes' => $result['sla_target_minutes'],
                'sla_max_minutes' => $result['sla_max_minutes'],
                'first_response_due_at' => $result['first_response_due_at']->toIso8601String(),
            ],
        ]);
    }

    /**
     * Daftar tiket (KF-03 & Tabel 2.23):
     * - Mahasiswa & Dosen: hanya melihat tiket milik sendiri.
     * - Petugas L1 & Admin L2: dapat melihat semua tiket atau filter berdasarkan status/prioritas/tier.
     * - Pimpinan: tidak memiliki akses ke daftar tiket operasional individu (hanya dashboard analitik anonim).
     */
    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $locale = app()->getLocale();

        $query = Ticket::query()
            ->with(['category', 'reporter:id,identity_number,name,role,faculty,study_program', 'assignee:id,name,role'])
            ->latest();

        if (! $user->canViewAllTickets() || $request->query('scope') === 'mine') {
            $query->where('reporter_id', $user->id);
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($priority = $request->query('priority')) {
            $query->where('priority', $priority);
        }

        if ($tier = $request->query('support_tier')) {
            $query->where('support_tier', $tier);
        }

        if ($categoryId = $request->query('category_id')) {
            $query->where('ticket_category_id', $categoryId);
        }

        $tickets = $query->get()->map(fn (Ticket $t) => $this->formatTicketSummary($t, $locale));

        return response()->json([
            'success' => true,
            'requirement_trace' => ['KF-03', 'KF-07', 'KN-01', 'KN-05'],
            'data' => $tickets,
        ]);
    }

    /**
     * Tabel 2.26 IPO KF-07:
     * Input: Teks keluhan dan kategori yang dipilih pengguna.
     * Proses: Keyword matching atau aturan klasifikasi untuk menentukan kategori dan tingkat prioritas.
     * Output: Tiket dengan ID (ticket_number), kategori, prioritas, status Submitted, dan notifikasi KF-04.
     */
    public function store(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $locale = app()->getLocale();

        $validated = $request->validate([
            'subject' => ['required', 'string', 'min:3', 'max:180'],
            'description' => ['required', 'string', 'min:5', 'max:5000'],
            'category_id' => ['nullable', 'integer', 'exists:ticket_categories,id'],
            'spada_course_context' => ['nullable', 'string', 'max:255'],
        ]);

        $now = Carbon::now();
        $classification = $this->classificationService->classify(
            $validated['subject'],
            $validated['description'],
            $validated['category_id'] ?? null,
            $now
        );

        $year = $now->format('Y');
        $seq = Ticket::query()->whereYear('created_at', $year)->count() + 1;
        do {
            $ticketNumber = sprintf('SPD-%s-%04d', $year, $seq);
            $exists = Ticket::query()->where('ticket_number', $ticketNumber)->exists();
            $seq++;
        } while ($exists);

        $isOutsideWorkHours = ! $this->operationalHoursService->isFormalWorkHours($now);

        $ticket = Ticket::query()->create([
            'ticket_number' => $ticketNumber,
            'reporter_id' => $user->id,
            'ticket_category_id' => $classification['ticket_category_id'],
            'subject' => $validated['subject'],
            'description_encrypted' => $validated['description'],
            'spada_course_context' => $validated['spada_course_context'] ?? null,
            'priority' => $classification['priority'],
            'priority_reason' => $classification['priority_reason'],
            'auto_classified' => $classification['auto_classified'],
            'classification_confidence' => $classification['classification_confidence'],
            'matched_keywords' => $classification['matched_keywords'],
            'status' => Ticket::STATUS_SUBMITTED,
            'support_tier' => 'L1',
            'first_response_due_at' => $classification['first_response_due_at'],
            'first_response_max_due_at' => $classification['first_response_max_due_at'],
            'submitted_outside_work_hours' => $isOutsideWorkHours,
        ]);

        $this->notificationService->recordStatusChangeAndNotify(
            $ticket,
            $user,
            null,
            Ticket::STATUS_SUBMITTED,
            'Tiket dibuat oleh pelapor dan diklasifikasikan otomatis oleh sistem (KF-07).',
            'ticket_created'
        );

        $ticket->load(['category', 'reporter:id,identity_number,name,role', 'statusHistories.changedBy:id,name,role']);

        return response()->json([
            'success' => true,
            'requirement_trace' => ['KF-07', 'KF-03', 'KF-04', 'KN-01', 'KN-05'],
            'message' => $locale === 'en'
                ? "Ticket {$ticket->ticket_number} created with automatic category '{$ticket->category?->localizedName('en')}' and priority '".strtoupper($ticket->priority)."'."
                : "Tiket {$ticket->ticket_number} berhasil dibuat dengan kategori '{$ticket->category?->localizedName('id')}' dan prioritas otomatis '".strtoupper($ticket->priority)."'.",
            'data' => $this->formatTicketDetail($ticket, $user, $locale),
        ], 201);
    }

    /**
     * Detail tiket beserta riwayat penanganan transparan (KF-03) dan percakapan terenkripsi (KN-05).
     */
    public function show(Request $request, string $ticketIdentifier): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $locale = app()->getLocale();

        $ticket = $this->findTicketByIdentifier($ticketIdentifier);

        if ($ticket->reporter_id !== $user->id && ! $user->canViewAllTickets()) {
            return response()->json([
                'success' => false,
                'error_code' => 'FORBIDDEN_TICKET_OWNERSHIP_KN_05',
                'message' => $locale === 'en'
                    ? 'Forbidden: You can only view your own tickets (Table 2.23 & KN-05).'
                    : 'Akses ditolak: Anda hanya diizinkan melihat tiket milik sendiri (Tabel 2.23 & KN-05).',
            ], 403);
        }

        $ticket->load([
            'category',
            'reporter:id,identity_number,name,email,role,faculty,study_program',
            'assignee:id,identity_number,name,role',
            'statusHistories.changedBy:id,name,role',
            'replies.user:id,name,role',
        ]);

        return response()->json([
            'success' => true,
            'requirement_trace' => ['KF-03', 'KF-07', 'KN-01', 'KN-05'],
            'data' => $this->formatTicketDetail($ticket, $user, $locale),
        ]);
    }

    /**
     * Tabel 2.26 IPO KF-03 & KF-04:
     * Input: Perubahan status tiket oleh petugas (Petugas L1 / Admin L2).
     * Proses: Menyimpan riwayat dan mengirim pemberitahuan ke pelapor.
     * Output: Status terbaru dan notifikasi ke pelapor.
     */
    public function updateStatus(Request $request, string $ticketIdentifier): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $locale = app()->getLocale();

        $ticket = $this->findTicketByIdentifier($ticketIdentifier);

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:'.implode(',', Ticket::STATUSES)],
            'note' => ['nullable', 'string', 'max:1000'],
            'assigned_to_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $oldStatus = $ticket->status;
        $newStatus = $validated['status'];
        $now = Carbon::now();

        $updates = [
            'status' => $newStatus,
            'assigned_to_id' => $validated['assigned_to_id'] ?? ($ticket->assigned_to_id ?: $user->id),
        ];

        // KN-01: Catat waktu respon pertama petugas jika belum pernah direspon
        if (! $ticket->first_responded_at && $user->canUpdateStatusAndReplyTicket()) {
            $updates['first_responded_at'] = $now;
        }

        if ($newStatus === Ticket::STATUS_RESOLVED && ! $ticket->resolved_at) {
            $updates['resolved_at'] = $now;
        }

        if ($newStatus === Ticket::STATUS_CLOSED && ! $ticket->closed_at) {
            $updates['closed_at'] = $now;
        }

        $ticket->update($updates);

        $result = $this->notificationService->recordStatusChangeAndNotify(
            $ticket,
            $user,
            $oldStatus,
            $newStatus,
            $validated['note'] ?? null,
            'status_changed'
        );

        $ticket->load([
            'category',
            'reporter:id,identity_number,name,email,role,faculty,study_program',
            'assignee:id,identity_number,name,role',
            'statusHistories.changedBy:id,name,role',
            'replies.user:id,name,role',
        ]);

        return response()->json([
            'success' => true,
            'requirement_trace' => ['KF-03', 'KF-04', 'KN-01'],
            'message' => $locale === 'en'
                ? "Ticket {$ticket->ticket_number} status updated to '{$newStatus}' and notification sent to reporter (KF-03 & KF-04)."
                : "Status tiket {$ticket->ticket_number} berhasil diperbarui menjadi '{$newStatus}' dan notifikasi telah dikirim ke pelapor (KF-03 & KF-04).",
            'data' => [
                'ticket' => $this->formatTicketDetail($ticket, $user, $locale),
                'generated_notification' => $result['notification']->toLocalizedArray($locale),
            ],
        ]);
    }

    /**
     * Menambahkan balasan pada tiket (pelapor maupun petugas L1/L2).
     * Jika petugas yang membalas: mencatat first_responded_at (KN-01) dan mengirim notifikasi (KF-04).
     */
    public function addReply(Request $request, string $ticketIdentifier): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $locale = app()->getLocale();

        $ticket = $this->findTicketByIdentifier($ticketIdentifier);

        if ($ticket->reporter_id !== $user->id && ! $user->canUpdateStatusAndReplyTicket()) {
            return response()->json([
                'success' => false,
                'message' => $locale === 'en'
                    ? 'Forbidden: You cannot reply to this ticket.'
                    : 'Akses ditolak: Anda tidak berhak membalas tiket ini.',
            ], 403);
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'min:2', 'max:5000'],
            'is_internal_note' => ['nullable', 'boolean'],
        ]);

        $isInternal = (bool) ($validated['is_internal_note'] ?? false);
        if ($isInternal && ! $user->canUpdateStatusAndReplyTicket()) {
            $isInternal = false;
        }

        $reply = TicketReply::query()->create([
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'message_encrypted' => $validated['message'],
            'is_internal_note' => $isInternal,
        ]);

        $notification = null;
        if ($user->canUpdateStatusAndReplyTicket() && $user->id !== $ticket->reporter_id) {
            $now = Carbon::now();
            $ticketUpdates = [
                'assigned_to_id' => $ticket->assigned_to_id ?: $user->id,
            ];

            if (! $ticket->first_responded_at) {
                $ticketUpdates['first_responded_at'] = $now;
            }

            if ($ticket->status === Ticket::STATUS_SUBMITTED && ! $isInternal) {
                $oldStatus = $ticket->status;
                $ticketUpdates['status'] = Ticket::STATUS_IN_PROGRESS;
                $ticket->update($ticketUpdates);

                $this->notificationService->recordStatusChangeAndNotify(
                    $ticket,
                    $user,
                    $oldStatus,
                    Ticket::STATUS_IN_PROGRESS,
                    'Petugas telah merespons laporan Anda.'
                );
            } else {
                $ticket->update($ticketUpdates);
            }

            if (! $isInternal) {
                $notification = $this->notificationService->notifyReplyAdded($ticket, $user, $validated['message']);
            }
        }

        return response()->json([
            'success' => true,
            'requirement_trace' => ['KF-03', 'KF-04', 'KN-01', 'KN-05'],
            'message' => $locale === 'en' ? 'Reply added successfully.' : 'Balasan tiket berhasil dikirim.',
            'data' => [
                'reply' => [
                    'id' => $reply->id,
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'role' => $user->role,
                    ],
                    'message' => $reply->message,
                    'is_internal_note' => $reply->is_internal_note,
                    'created_at' => $reply->created_at?->toIso8601String(),
                ],
                'ticket_status' => $ticket->status,
                'first_responded_at' => $ticket->first_responded_at?->toIso8601String(),
                'first_response_minutes' => $ticket->firstResponseMinutes(),
                'notification' => $notification?->toLocalizedArray($locale),
            ],
        ], 201);
    }

    /**
     * Tabel 2.13: Eskalasi tiket dari Petugas Helpdesk (L1) ke Administrator Server/Jaringan (L2)
     * beserta kronologi teknis.
     */
    public function escalateToL2(Request $request, string $ticketIdentifier): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $locale = app()->getLocale();

        $ticket = $this->findTicketByIdentifier($ticketIdentifier);

        $validated = $request->validate([
            'escalation_note' => ['required', 'string', 'min:5', 'max:2000'],
            'assigned_to_l2_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $oldStatus = $ticket->status;
        $now = Carbon::now();

        $l2AdminId = $validated['assigned_to_l2_id']
            ?? User::query()->where('role', User::ROLE_ADMIN_L2)->value('id');

        $ticket->update([
            'support_tier' => 'L2',
            'status' => Ticket::STATUS_IN_PROGRESS,
            'escalation_note' => $validated['escalation_note'],
            'assigned_to_id' => $l2AdminId ?? $ticket->assigned_to_id,
            'first_responded_at' => $ticket->first_responded_at ?: $now,
        ]);

        $result = $this->notificationService->recordStatusChangeAndNotify(
            $ticket,
            $user,
            $oldStatus,
            Ticket::STATUS_IN_PROGRESS,
            'Eskalasi L1 ke Admin L2: '.$validated['escalation_note'],
            'ticket_escalated'
        );

        return response()->json([
            'success' => true,
            'requirement_trace' => ['KF-03', 'KF-04', 'Tabel-2.13'],
            'message' => $locale === 'en'
                ? "Ticket {$ticket->ticket_number} escalated to L2 Server/Network Administrator."
                : "Tiket {$ticket->ticket_number} berhasil dieskalasi ke Administrator Server/Jaringan (L2).",
            'data' => [
                'ticket_number' => $ticket->ticket_number,
                'support_tier' => $ticket->support_tier,
                'status' => $ticket->status,
                'escalation_note' => $ticket->escalation_note,
                'notification' => $result['notification']->toLocalizedArray($locale),
            ],
        ]);
    }

    private function findTicketByIdentifier(string $identifier): Ticket
    {
        return Ticket::query()
            ->where('ticket_number', $identifier)
            ->orWhere('id', is_numeric($identifier) ? (int) $identifier : -1)
            ->firstOrFail();
    }

    private function formatTicketSummary(Ticket $ticket, string $locale): array
    {
        return [
            'id' => $ticket->id,
            'ticket_number' => $ticket->ticket_number,
            'subject' => $ticket->subject,
            'category' => $ticket->category?->toLocalizedArray($locale),
            'priority' => $ticket->priority,
            'priority_reason' => $ticket->priority_reason,
            'auto_classified' => $ticket->auto_classified,
            'status' => $ticket->status,
            'support_tier' => $ticket->support_tier,
            'reporter' => $ticket->reporter ? [
                'id' => $ticket->reporter->id,
                'identity_number' => $ticket->reporter->identity_number,
                'name' => $ticket->reporter->name,
                'role' => $ticket->reporter->role,
                'faculty' => $ticket->reporter->faculty,
                'study_program' => $ticket->reporter->study_program,
            ] : null,
            'assignee' => $ticket->assignee ? [
                'id' => $ticket->assignee->id,
                'name' => $ticket->assignee->name,
                'role' => $ticket->assignee->role,
            ] : null,
            'sla_kn01' => [
                'first_response_due_at' => $ticket->first_response_due_at?->toIso8601String(),
                'first_response_max_due_at' => $ticket->first_response_max_due_at?->toIso8601String(),
                'first_responded_at' => $ticket->first_responded_at?->toIso8601String(),
                'first_response_minutes' => $ticket->firstResponseMinutes(),
                'within_target' => $ticket->isFirstResponseWithinTarget(),
            ],
            'submitted_outside_work_hours' => $ticket->submitted_outside_work_hours,
            'created_at' => $ticket->created_at?->toIso8601String(),
            'updated_at' => $ticket->updated_at?->toIso8601String(),
        ];
    }

    private function formatTicketDetail(Ticket $ticket, User $viewer, string $locale): array
    {
        $canSeeInternal = $viewer->canUpdateStatusAndReplyTicket();

        $replies = $ticket->replies
            ->filter(fn (TicketReply $r) => $canSeeInternal || ! $r->is_internal_note)
            ->values()
            ->map(fn (TicketReply $r) => [
                'id' => $r->id,
                'user' => $r->user ? [
                    'id' => $r->user->id,
                    'name' => $r->user->name,
                    'role' => $r->user->role,
                ] : null,
                'message' => $r->message,
                'is_internal_note' => $r->is_internal_note,
                'created_at' => $r->created_at?->toIso8601String(),
            ]);

        $histories = $ticket->statusHistories->map(fn ($h) => [
            'id' => $h->id,
            'old_status' => $h->old_status,
            'new_status' => $h->new_status,
            'support_tier' => $h->support_tier,
            'note' => $h->note,
            'changed_by' => $h->changedBy ? [
                'id' => $h->changedBy->id,
                'name' => $h->changedBy->name,
                'role' => $h->changedBy->role,
            ] : null,
            'created_at' => $h->created_at?->toIso8601String(),
        ]);

        return array_merge($this->formatTicketSummary($ticket, $locale), [
            'description' => $ticket->description,
            'spada_course_context' => $ticket->spada_course_context,
            'classification_confidence' => $ticket->classification_confidence,
            'matched_keywords' => $ticket->matched_keywords,
            'escalation_note' => $ticket->escalation_note,
            'chatbot_session_id' => $ticket->chatbot_session_id,
            'status_histories' => $histories,
            'replies' => $replies,
        ]);
    }
}

