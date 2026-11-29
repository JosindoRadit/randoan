<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

class Article extends Model
{
    use HasFactory;
    use HasLocalizedSlug;
    use HasTranslations;

    public array $translatable = [
        'slug', 'title', 'excerpt', 'body', 'meta_title', 'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'published_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->whereNotNull('published_at');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function readingMinutes(): int
    {
        $words = str_word_count(strip_tags($this->getTranslation('body', app()->getLocale())));

        return max(1, (int) ceil($words / 200));
    }
}
