<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class GalleryItem extends Model
{
    use HasFactory;
    use HasTranslations;

    public array $translatable = ['title', 'alt'];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }
}
