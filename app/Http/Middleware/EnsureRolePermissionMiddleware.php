<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRolePermissionMiddleware
{
    /**
     * Tabel 2.23 & KN-05: Penegakan Matriks Hak Akses Berdasarkan Peran.
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        /** @var User|null $user */
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => app()->getLocale() === 'en'
                    ? 'Unauthenticated.'
                    : 'Anda harus login terlebih dahulu.',
            ], 401);
        }

        $allowed = match ($permission) {
            'use_chatbot_and_create_ticket' => $user->canUseChatbotAndCreateTicket(),
            'view_own_tickets' => $user->canViewOwnTickets(),
            'view_all_tickets' => $user->canViewAllTickets(),
            'update_status_and_reply_ticket' => $user->canUpdateStatusAndReplyTicket(),
            'manage_faq' => $user->canManageFaq(),
            'manage_faq_full' => $user->canManageFaqFullAndCategories(),
            'view_analytics' => $user->canViewAnalyticsDashboard(),
            'manage_system_config' => $user->canManageSystemConfig(),
            default => false,
        };

        if (! $allowed) {
            return response()->json([
                'success' => false,
                'error_code' => 'FORBIDDEN_BY_RBAC_MATRIX_TABEL_2_23',
                'role' => $user->role,
                'required_permission' => $permission,
                'message' => app()->getLocale() === 'en'
                    ? "Access denied for role '{$user->role}' on permission '{$permission}' (Table 2.23 RBAC Matrix)."
                    : "Akses ditolak untuk peran '{$user->role}' pada fungsi '{$permission}' sesuai Matriks Hak Akses Tabel 2.23.",
            ], 403);
        }

        return $next($request);
    }
}

