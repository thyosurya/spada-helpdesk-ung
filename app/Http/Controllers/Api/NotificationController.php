<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TicketNotification;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * KF-04: Daftar notifikasi pembaruan status tiket milik pengguna (dwibahasa id/en).
     */
    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $locale = app()->getLocale();

        $query = $user->ticketNotifications()
            ->with('ticket:id,ticket_number,subject,status,priority')
            ->latest();

        if ($request->boolean('unread_only')) {
            $query->where('is_read', false);
        }

        $notifications = $query->get()->map(fn (TicketNotification $n) => $n->toLocalizedArray($locale));

        return response()->json([
            'success' => true,
            'requirement_trace' => ['KF-04', 'KF-03', 'KN-06'],
            'data' => [
                'unread_count' => $user->ticketNotifications()->where('is_read', false)->count(),
                'notifications' => $notifications,
            ],
        ]);
    }

    /**
     * Menandai satu notifikasi sebagai sudah dibaca.
     */
    public function markAsRead(Request $request, int $id): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $locale = app()->getLocale();

        $notification = TicketNotification::query()
            ->where('user_id', $user->id)
            ->findOrFail($id);

        $notification->update([
            'is_read' => true,
            'read_at' => Carbon::now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => $locale === 'en' ? 'Notification marked as read.' : 'Notifikasi ditandai sudah dibaca.',
            'data' => $notification->toLocalizedArray($locale),
        ]);
    }

    /**
     * Menandai seluruh notifikasi pengguna sebagai sudah dibaca.
     */
    public function markAllAsRead(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $locale = app()->getLocale();

        $updated = $user->ticketNotifications()
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => Carbon::now(),
            ]);

        return response()->json([
            'success' => true,
            'message' => $locale === 'en'
                ? "{$updated} notifications marked as read."
                : "{$updated} notifikasi ditandai sudah dibaca.",
            'data' => [
                'marked_count' => $updated,
                'unread_count' => 0,
            ],
        ]);
    }
}

