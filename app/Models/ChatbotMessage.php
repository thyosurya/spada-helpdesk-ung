<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatbotMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'chatbot_session_id',
        'sender_type',
        'message_encrypted',
        'matched_faq_id',
        'confidence_score',
        'suggest_handover',
        'is_helpful',
        'metadata',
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
            'confidence_score' => 'float',
            'suggest_handover' => 'boolean',
            'is_helpful' => 'boolean',
            'metadata' => 'array',
        ];
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(ChatbotSession::class, 'chatbot_session_id');
    }

    public function matchedFaq(): BelongsTo
    {
        return $this->belongsTo(Faq::class, 'matched_faq_id');
    }

    public function getMessageAttribute(): string
    {
        return (string) $this->message_encrypted;
    }

    public function setMessageAttribute(string $value): void
    {
        $this->attributes['message_encrypted'] = encrypt($value);
    }

    /**
     * KN-05 (Tabel 2.22): Penyamaran isi pesan untuk log / analitik.
     */
    public function getMaskedMessageAttribute(): string
    {
        $text = $this->message;
        if (mb_strlen($text) <= 12) {
            return '[Transkrip Dilindungi KN-05]';
        }

        return mb_substr($text, 0, 12).'... [Transkrip Dilindungi KN-05]';
    }
}

