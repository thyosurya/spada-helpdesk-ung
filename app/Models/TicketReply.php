<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketReply extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'user_id',
        'message_encrypted',
        'is_internal_note',
    ];

    protected $hidden = [
        'message_encrypted',
    ];

    protected $appends = [
        'message',
    ];

    protected function casts(): array
    {
        return [
            'message_encrypted' => 'encrypted',
            'is_internal_note' => 'boolean',
        ];
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getMessageAttribute(): string
    {
        return (string) $this->message_encrypted;
    }
}

