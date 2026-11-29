<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class Product extends Model
{
    use HasFactory;
    use HasLocalizedSlug;
    use HasTranslations;

    public array $translatable = ['slug', 'name', 'tagline', 'description'];

    protected function casts(): array
    {
        return [
            'specs' => 'array',
            'features' => 'array',
            'applications' => 'array',
            'gallery' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }
}
