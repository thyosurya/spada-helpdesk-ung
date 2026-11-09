<?php

namespace App\Services;

use App\Models\Ticket;
use App\Models\TicketNotification;
use App\Models\TicketStatusHistory;
use App\Models\User;

class TicketNotificationService
{
    /**
     * Tabel 2.26 IPO KF-03 & KF-04:
     * Input: Perubahan status tiket oleh petugas
     * Proses: Menyimpan riwayat dan mengirim pemberitahuan (dwibahasa id/en)
     * Output: Status terbaru dan notifikasi ke pelapor
     */
    public function recordStatusChangeAndNotify(
        Ticket $ticket,
        User $actor,
        ?string $oldStatus,
        string $newStatus,
        ?string $note = null,
        string $notificationType = 'status_changed'
    ): array {
        $history = TicketStatusHistory::query()->create([
            'ticket_id' => $ticket->id,
            'changed_by_id' => $actor->id,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'support_tier' => $ticket->support_tier,
            'note' => $note,
        ]);

        if ($notificationType === 'ticket_created') {
            $titleId = "Tiket {$ticket->ticket_number} Berhasil Dibuat";
            $titleEn = "Ticket {$ticket->ticket_number} Successfully Created";
            $msgId = "Laporan Anda \"{$ticket->subject}\" telah diterima dengan status {$newStatus} dan prioritas ".strtoupper($ticket->priority).'.';
            $msgEn = "Your report \"{$ticket->subject}\" has been received with status {$newStatus} and priority ".strtoupper($ticket->priority).'.';
        } elseif ($notificationType === 'ticket_escalated') {
            $titleId = "Tiket {$ticket->ticket_number} Dieskalasi ke Tim Teknis {$ticket->support_tier}";
            $titleEn = "Ticket {$ticket->ticket_number} Escalated to {$ticket->support_tier} Technical Team";
            $msgId = "Laporan Anda sedang ditangani lebih lanjut oleh tim {$ticket->support_tier} (Status: {$newStatus}).".($note ? " Catatan: {$note}" : '');
            $msgEn = "Your report is being handled further by the {$ticket->support_tier} team (Status: {$newStatus}).".($note ? " Note: {$note}" : '');
        } else {
            $titleId = "Pembaruan Status Tiket {$ticket->ticket_number}: {$newStatus}";
            $titleEn = "Ticket {$ticket->ticket_number} Status Update: {$newStatus}";
            $msgId = "Status laporan \"{$ticket->subject}\" berubah dari ".($oldStatus ?? '-')." menjadi {$newStatus}.".($note ? " Catatan petugas: {$note}" : '');
            $msgEn = "Status of report \"{$ticket->subject}\" changed from ".($oldStatus ?? '-')." to {$newStatus}.".($note ? " Officer note: {$note}" : '');
        }

        $notification = TicketNotification::query()->create([
            'user_id' => $ticket->reporter_id,
            'ticket_id' => $ticket->id,
            'type' => $notificationType,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'title_id' => $titleId,
            'title_en' => $titleEn,
            'message_id' => $msgId,
            'message_en' => $msgEn,
            'is_read' => false,
        ]);

        return [
            'history' => $history,
            'notification' => $notification,
        ];
    }

    /**
     * Mengirim notifikasi ketika petugas membalas tiket pelapor (KF-04).
     */
    public function notifyReplyAdded(Ticket $ticket, User $replier, string $replyPreview): TicketNotification
    {
        $shortPreview = mb_strlen($replyPreview) > 100
            ? mb_substr($replyPreview, 0, 100).'...'
            : $replyPreview;

        return TicketNotification::query()->create([
            'user_id' => $ticket->reporter_id,
            'ticket_id' => $ticket->id,
            'type' => 'ticket_replied',
            'old_status' => $ticket->status,
            'new_status' => $ticket->status,
            'title_id' => "Balasan Baru pada Tiket {$ticket->ticket_number}",
            'title_en' => "New Reply on Ticket {$ticket->ticket_number}",
            'message_id' => "Petugas ({$replier->name}) membalas laporan Anda: \"{$shortPreview}\"",
            'message_en' => "Helpdesk officer ({$replier->name}) replied to your ticket: \"{$shortPreview}\"",
            'is_read' => false,
        ]);
    }
}

