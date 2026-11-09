<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    use HasFactory;

    public const STATUS_SUBMITTED = 'Submitted';
    public const STATUS_IN_REVIEW = 'In Review';
    public const STATUS_IN_PROGRESS = 'In Progress';
    public const STATUS_RESOLVED = 'Resolved';
    public const STATUS_CLOSED = 'Closed';

    public const STATUSES = [
        self::STATUS_SUBMITTED,
        self::STATUS_IN_REVIEW,
        self::STATUS_IN_PROGRESS,
        self::STATUS_RESOLVED,
        self::STATUS_CLOSED,
    ];

    public const PRIORITY_URGENT = 'urgent';
    public const PRIORITY_HIGH = 'high';
    public const PRIORITY_MEDIUM = 'medium';
    public const PRIORITY_LOW = 'low';

    public const PRIORITIES = [
        self::PRIORITY_URGENT,
        self::PRIORITY_HIGH,
        self::PRIORITY_MEDIUM,
        self::PRIORITY_LOW,
    ];

    protected $fillable = [
        'ticket_number',
        'reporter_id',
        'ticket_category_id',
        'assigned_to_id',
        'chatbot_session_id',
        'subject',
        'description_encrypted',
        'spada_course_context',
        'priority',
        'priority_reason',
        'auto_classified',
        'classification_confidence',
        'matched_keywords',
        'status',
        'support_tier',
        'escalation_note',
        'first_response_due_at',
        'first_response_max_due_at',
        'first_responded_at',
        'resolved_at',
        'closed_at',
        'submitted_outside_work_hours',
    ];

    protected $hidden = [
        'description_encrypted',
    ];

    protected $appends = [
        'description',
    ];

    protected function casts(): array
    {
        return [
            'description_encrypted' => 'encrypted',
            'auto_classified' => 'boolean',
            'classification_confidence' => 'float',
            'matched_keywords' => 'array',
            'first_response_due_at' => 'datetime',
            'first_response_max_due_at' => 'datetime',
            'first_responded_at' => 'datetime',
            'resolved_at' => 'datetime',
            'closed_at' => 'datetime',
            'submitted_outside_work_hours' => 'boolean',
        ];
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(TicketCategory::class, 'ticket_category_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to_id');
    }

    public function chatbotSession(): BelongsTo
    {
        return $this->belongsTo(ChatbotSession::class, 'chatbot_session_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(TicketReply::class, 'ticket_id');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(TicketStatusHistory::class, 'ticket_id')->orderBy('created_at', 'asc');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(TicketNotification::class, 'ticket_id');
    }

    public function getDescriptionAttribute(): string
    {
        return (string) $this->description_encrypted;
    }

    /**
     * KN-01: Menghitung waktu respon pertama dalam menit (jika sudah direspon).
     */
    public function firstResponseMinutes(): ?float
    {
        if (! $this->first_responded_at || ! $this->created_at) {
            return null;
        }

        return round($this->created_at->diffInSeconds($this->first_responded_at) / 60, 2);
    }

    /**
     * KN-01: Mengecek apakah respon pertama memenuhi target < 15 menit (atau sesuai target kategori).
     */
    public function isFirstResponseWithinTarget(): ?bool
    {
        if (! $this->first_responded_at || ! $this->first_response_due_at) {
            return null;
        }

        return $this->first_responded_at->lte($this->first_response_due_at);
    }

    /**
     * KN-05 (Tabel 2.22): Representasi tiket dengan identitas pelapor & isi keluhan disamarkan untuk analitik.
     */
    public function toAnonymizedArray(string $locale = 'id'): array
    {
        return [
            'id' => $this->id,
            'ticket_number' => $this->ticket_number,
            'reporter_masked' => [
                'identity_number' => $this->reporter?->masked_identity_number ?? '***',
                'name' => $this->reporter?->masked_name ?? '***',
                'role' => $this->reporter?->role,
                'faculty' => $this->reporter?->faculty,
                'study_program' => $this->reporter?->study_program,
            ],
            'category' => $this->category?->localizedName($locale),
            'subject' => $this->subject,
            'description_masked' => '[Isi Pesan Aduan Dilindungi KN-05]',
            'priority' => $this->priority,
            'status' => $this->status,
            'support_tier' => $this->support_tier,
            'auto_classified' => $this->auto_classified,
            'first_response_minutes' => $this->firstResponseMinutes(),
            'within_target_15m' => $this->isFirstResponseWithinTarget(),
            'submitted_outside_work_hours' => $this->submitted_outside_work_hours,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}

