<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_MAHASISWA = 'mahasiswa';
    public const ROLE_DOSEN = 'dosen';
    public const ROLE_PETUGAS_L1 = 'petugas_l1';
    public const ROLE_ADMIN_L2 = 'admin_l2';
    public const ROLE_PIMPINAN = 'pimpinan';

    public const ROLES = [
        self::ROLE_MAHASISWA,
        self::ROLE_DOSEN,
        self::ROLE_PETUGAS_L1,
        self::ROLE_ADMIN_L2,
        self::ROLE_PIMPINAN,
    ];

    protected $fillable = [
        'identity_number',
        'name',
        'email',
        'role',
        'faculty',
        'study_program',
        'preferred_locale',
        'privacy_consent_at',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'privacy_consent_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'reporter_id');
    }

    public function assignedTickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'assigned_to_id');
    }

    public function chatbotSessions(): HasMany
    {
        return $this->hasMany(ChatbotSession::class, 'user_id');
    }

    public function ticketNotifications(): HasMany
    {
        return $this->hasMany(TicketNotification::class, 'user_id');
    }

    /**
     * Tabel 2.23: Memakai chatbot dan membuat tiket
     */
    public function canUseChatbotAndCreateTicket(): bool
    {
        return in_array($this->role, [
            self::ROLE_MAHASISWA,
            self::ROLE_DOSEN,
            self::ROLE_PETUGAS_L1,
            self::ROLE_ADMIN_L2,
        ], true);
    }

    /**
     * Tabel 2.23: Melihat tiket milik sendiri
     */
    public function canViewOwnTickets(): bool
    {
        return in_array($this->role, [
            self::ROLE_MAHASISWA,
            self::ROLE_DOSEN,
            self::ROLE_PETUGAS_L1,
            self::ROLE_ADMIN_L2,
        ], true);
    }

    /**
     * Tabel 2.23: Melihat semua tiket
     */
    public function canViewAllTickets(): bool
    {
        return in_array($this->role, [
            self::ROLE_PETUGAS_L1,
            self::ROLE_ADMIN_L2,
        ], true);
    }

    /**
     * Tabel 2.23: Mengubah status dan membalas tiket
     */
    public function canUpdateStatusAndReplyTicket(): bool
    {
        return in_array($this->role, [
            self::ROLE_PETUGAS_L1,
            self::ROLE_ADMIN_L2,
        ], true);
    }

    /**
     * Tabel 2.23: Mengelola FAQ dan kategori (Petugas L1: Terbatas, Admin L2: Ya)
     */
    public function canManageFaq(): bool
    {
        return in_array($this->role, [
            self::ROLE_PETUGAS_L1,
            self::ROLE_ADMIN_L2,
        ], true);
    }

    /**
     * Petugas L1 hanya memiliki akses terbatas pada FAQ (tidak boleh hapus FAQ / kelola kategori).
     * Admin L2 memiliki akses penuh.
     */
    public function canManageFaqFullAndCategories(): bool
    {
        return $this->role === self::ROLE_ADMIN_L2;
    }

    /**
     * Tabel 2.23: Melihat dashboard analitik (identitas disamarkan)
     */
    public function canViewAnalyticsDashboard(): bool
    {
        return in_array($this->role, [
            self::ROLE_PETUGAS_L1,
            self::ROLE_ADMIN_L2,
            self::ROLE_PIMPINAN,
        ], true);
    }

    /**
     * Tabel 2.23: Mengatur konfigurasi SLA dan sistem
     */
    public function canManageSystemConfig(): bool
    {
        return $this->role === self::ROLE_ADMIN_L2;
    }

    /**
     * Representasi Matriks Hak Akses (Tabel 2.23) untuk pengguna ini.
     */
    public function permissionsMatrix(): array
    {
        return [
            'use_chatbot_and_create_ticket' => $this->canUseChatbotAndCreateTicket(),
            'view_own_tickets' => $this->canViewOwnTickets(),
            'view_all_tickets' => $this->canViewAllTickets(),
            'update_status_and_reply_ticket' => $this->canUpdateStatusAndReplyTicket(),
            'manage_faq_and_categories' => $this->role === self::ROLE_ADMIN_L2
                ? 'full'
                : ($this->role === self::ROLE_PETUGAS_L1 ? 'limited' : false),
            'view_anonymized_analytics_dashboard' => $this->canViewAnalyticsDashboard(),
            'manage_sla_and_system_config' => $this->canManageSystemConfig(),
        ];
    }

    /**
     * KN-05 (Tabel 2.22): Penyamaran NIM / NIDN untuk privasi log & analitik.
     */
    public function getMaskedIdentityNumberAttribute(): string
    {
        $id = (string) $this->identity_number;
        $len = strlen($id);
        if ($len <= 4) {
            return str_repeat('*', $len);
        }

        return substr($id, 0, 3).str_repeat('*', max(2, $len - 5)).substr($id, -2);
    }

    /**
     * KN-05 (Tabel 2.22): Penyamaran nama lengkap untuk privasi log & analitik.
     */
    public function getMaskedNameAttribute(): string
    {
        $parts = preg_split('/\s+/', trim((string) $this->name)) ?: [];

        return implode(' ', array_map(function (string $part) {
            if (mb_strlen($part) <= 2) {
                return mb_substr($part, 0, 1).'*';
            }

            return mb_substr($part, 0, 2).str_repeat('*', min(4, mb_strlen($part) - 2));
        }, $parts));
    }
}
