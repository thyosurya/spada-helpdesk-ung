<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Login menggunakan NIM/NIDN (identity_number) atau email beserta password.
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string'],
        ]);

        $user = User::query()
            ->where('identity_number', $validated['login'])
            ->orWhere('email', $validated['login'])
            ->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            $locale = app()->getLocale();

            return response()->json([
                'success' => false,
                'message' => $locale === 'en'
                    ? 'Invalid NIM/NIDN/Email or password.'
                    : 'NIM/NIDN/Email atau kata sandi tidak sesuai.',
            ], 401);
        }

        $tokenName = $validated['device_name'] ?? 'spada-helpdesk-client';
        $token = $user->createToken($tokenName)->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => app()->getLocale() === 'en' ? 'Login successful.' : 'Login berhasil.',
            'data' => [
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'identity_number' => $user->identity_number,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'faculty' => $user->faculty,
                    'study_program' => $user->study_program,
                    'preferred_locale' => $user->preferred_locale,
                    'permissions_matrix_tabel_2_23' => $user->permissionsMatrix(),
                ],
            ],
        ]);
    }

    /**
     * Profil pengguna yang sedang login beserta Matriks Hak Akses Tabel 2.23 & jumlah notifikasi (KF-04).
     */
    public function me(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $user->id,
                'identity_number' => $user->identity_number,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'faculty' => $user->faculty,
                'study_program' => $user->study_program,
                'preferred_locale' => $user->preferred_locale,
                'unread_notifications_count' => $user->ticketNotifications()->where('is_read', false)->count(),
                'permissions_matrix_tabel_2_23' => $user->permissionsMatrix(),
            ],
        ]);
    }

    /**
     * KN-06 (Tabel 2.28): Mengubah preferensi bahasa antarmuka (id / en).
     */
    public function updateLocale(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'locale' => ['required', 'string', 'in:id,en'],
        ]);

        /** @var User $user */
        $user = $request->user();
        $user->update([
            'preferred_locale' => $validated['locale'],
        ]);

        app()->setLocale($validated['locale']);

        return response()->json([
            'success' => true,
            'message' => $validated['locale'] === 'en'
                ? 'Interface language updated to English (KN-06).'
                : 'Bahasa antarmuka berhasil diubah ke Bahasa Indonesia (KN-06).',
            'data' => [
                'preferred_locale' => $user->preferred_locale,
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()?->currentAccessToken()?->delete();

        return response()->json([
            'success' => true,
            'message' => app()->getLocale() === 'en' ? 'Logged out successfully.' : 'Berhasil keluar dari sesi.',
        ]);
    }

    /**
     * Daftar akun demo untuk mempermudah pengujian Black-Box seluruh peran pada Tabel 2.23.
     */
    public function demoAccounts(): JsonResponse
    {
        $users = User::query()
            ->select(['id', 'identity_number', 'name', 'email', 'role', 'faculty', 'study_program', 'preferred_locale'])
            ->orderBy('id')
            ->get()
            ->map(fn (User $u) => [
                'identity_number' => $u->identity_number,
                'name' => $u->name,
                'email' => $u->email,
                'role' => $u->role,
                'faculty' => $u->faculty,
                'study_program' => $u->study_program,
                'default_password' => 'password123',
                'permissions_matrix_tabel_2_23' => $u->permissionsMatrix(),
            ]);

        return response()->json([
            'success' => true,
            'data' => $users,
        ]);
    }
}

