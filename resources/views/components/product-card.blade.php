@props(['product'])

@php
    $name = $product->getTranslation('name', app()->getLocale());
    $tagline = $product->getTranslation('tagline', app()->getLocale());
@endphp

<article class="wp-card" data-reveal>
    <a href="{{ locale_route('product', $product) }}" tabindex="-1" aria-hidden="true">
        <img src="{{ asset($product->image) }}" alt="{{ $name }}" loading="lazy">
    </a>
    <h3><a href="{{ locale_route('product', $product) }}">{{ $name }}</a></h3>
    <p>{{ $tagline }}</p>
    <a class="wp-card-more" href="{{ locale_route('product', $product) }}">
        <span>{{ __('ui.cta.detail') }}</span><x-tf-icon name="tf-fas-arrow-circle-right" class="size-[18px] text-primary-600" />
    </a>
</article>
