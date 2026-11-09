<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Faq extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_category_id',
        'slug',
        'question_id',
        'question_en',
        'answer_id',
        'answer_en',
        'steps_id',
        'steps_en',
        'keywords_id',
        'keywords_en',
        'view_count',
        'helpful_count',
        'not_helpful_count',
        'is_published',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'steps_id' => 'array',
            'steps_en' => 'array',
            'keywords_id' => 'array',
            'keywords_en' => 'array',
            'view_count' => 'integer',
            'helpful_count' => 'integer',
            'not_helpful_count' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(TicketCategory::class, 'ticket_category_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function localizedQuestion(string $locale = 'id'): string
    {
        return $locale === 'en' ? ($this->question_en ?: $this->question_id) : $this->question_id;
    }

    public function localizedAnswer(string $locale = 'id'): string
    {
        return $locale === 'en' ? ($this->answer_en ?: $this->answer_id) : $this->answer_id;
    }

    public function localizedSteps(string $locale = 'id'): array
    {
        return $locale === 'en' ? ($this->steps_en ?: ($this->steps_id ?? [])) : ($this->steps_id ?? []);
    }

    public function toLocalizedArray(string $locale = 'id'): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'category' => $this->category?->toLocalizedArray($locale),
            'question' => $this->localizedQuestion($locale),
            'question_id' => $this->question_id,
            'question_en' => $this->question_en,
            'answer' => $this->localizedAnswer($locale),
            'answer_id' => $this->answer_id,
            'answer_en' => $this->answer_en,
            'steps' => $this->localizedSteps($locale),
            'keywords_id' => $this->keywords_id,
            'keywords_en' => $this->keywords_en,
            'view_count' => $this->view_count,
            'helpful_count' => $this->helpful_count,
            'not_helpful_count' => $this->not_helpful_count,
            'is_published' => $this->is_published,
        ];
    }
}

