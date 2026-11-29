<?php

use App\Models\Article;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

if (! function_exists('locale_route')) {
    function locale_route(string $name, mixed $parameters = [], bool $absolute = true): string
    {
        $parameters = $parameters instanceof Model ? [$parameters] : $parameters;

        return route(app()->getLocale().'.'.$name, $parameters, $absolute);
    }
}

if (! function_exists('switch_locale_url')) {
    function switch_locale_url(string $locale): string
    {
        $route = request()->route();

        if (! $route || ! str_contains((string) $route->getName(), '.')) {
            return route($locale.'.home');
        }

        $parameters = $route->parameters();

        foreach ($parameters as $key => $value) {
            if ($value instanceof Product || $value instanceof Article) {
                $parameters[$key] = $value->getTranslation('slug', $locale);
            }
        }

        try {
            return route($locale.'.'.Str::after($route->getName(), '.'), $parameters);
        } catch (Throwable) {
            return route($locale.'.home');
        }
    }
}

if (! function_exists('wa_link')) {
    function wa_link(?string $message = null, ?string $number = null): string
    {
        $number ??= config('randoan.primary_whatsapp');
        $text = $message ?? __('ui.misc.whatsapp_general');

        return 'https://wa.me/'.$number.($text !== '' ? '?text='.rawurlencode($text) : '');
    }
}

if (! function_exists('idr')) {
    function idr(int|float $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }
}
