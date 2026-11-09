<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TicketCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'name_id',
        'name_en',
        'description_id',
        'description_en',
        'default_priority',
        'keywords_id',
        'keywords_en',
        'sla_first_response_minutes',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'keywords_id' => 'array',
            'keywords_en' => 'array',
            'sla_first_response_minutes' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class, 'ticket_category_id');
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'ticket_category_id');
    }

    public function localizedName(string $locale = 'id'): string
    {
        return $locale === 'en' ? ($this->name_en ?: $this->name_id) : $this->name_id;
    }

    public function localizedDescription(string $locale = 'id'): ?string
    {
        return $locale === 'en' ? ($this->description_en ?: $this->description_id) : $this->description_id;
    }

    public function toLocalizedArray(string $locale = 'id'): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->localizedName($locale),
            'name_id' => $this->name_id,
            'name_en' => $this->name_en,
            'description' => $this->localizedDescription($locale),
            'default_priority' => $this->default_priority,
            'sla_first_response_minutes' => $this->sla_first_response_minutes,
            'is_active' => $this->is_active,
        ];
    }
}

