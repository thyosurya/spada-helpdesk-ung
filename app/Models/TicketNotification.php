<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ticket_id',
        'type',
        'old_status',
        'new_status',
        'title_id',
        'title_en',
        'message_id',
        'message_en',
        'is_read',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'read_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }

    public function localizedTitle(string $locale = 'id'): string
    {
        return $locale === 'en' ? ($this->title_en ?: $this->title_id) : $this->title_id;
    }

    public function localizedMessage(string $locale = 'id'): string
    {
        return $locale === 'en' ? ($this->message_en ?: $this->message_id) : $this->message_id;
    }

    public function toLocalizedArray(string $locale = 'id'): array
    {
        return [
            'id' => $this->id,
            'ticket_id' => $this->ticket_id,
            'ticket_number' => $this->ticket?->ticket_number,
            'type' => $this->type,
            'old_status' => $this->old_status,
            'new_status' => $this->new_status,
            'title' => $this->localizedTitle($locale),
            'message' => $this->localizedMessage($locale),
            'is_read' => $this->is_read,
            'read_at' => $this->read_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}

