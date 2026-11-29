<?php

namespace App\Models\Concerns;

trait HasLocalizedSlug
{
    public function resolveRouteBinding($value, $field = null)
    {
        return static::query()
            ->where('slug->'.app()->getLocale(), $value)
            ->orWhere('slug->id', $value)
            ->orWhere('slug->en', $value)
            ->first();
    }

    public function getRouteKey()
    {
        return $this->getTranslation('slug', app()->getLocale());
    }
}
