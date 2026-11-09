<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChatbotSession extends Model
{
    use HasFactory;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_RESOLVED_BY_BOT = 'resolved_by_bot';
    public const STATUS_HANDED_OVER = 'handed_over_to_ticket';
    public const STATUS_CLOSED = 'closed';

    protected $fillable = [
        'session_uuid',
        'user_id',
        'spada_page_context',
        'spada_course_name',
        'locale',
        'status',
        'last_confidence_score',
        'escalated_ticket_id',
        'handed_over_at',
    ];

    protected function casts(): array
    {
        return [
            'last_confidence_score' => 'float',
            'handed_over_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ChatbotMessage::class, 'chatbot_session_id');
    }

    public function escalatedTicket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'escalated_ticket_id');
    }
}

