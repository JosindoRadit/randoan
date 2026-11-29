@props([
    'title',
    'lead' => null,
    'message' => null,
])

<section class="wp-section wp-section-gray">
    <div class="container-x">
        <div class="wp-heading" style="background:#fff">
            <img class="wp-heading-mark" src="{{ asset('/images/judul.png') }}" alt="" aria-hidden="true">
            <div style="flex:1">
                <h2>{{ $title }}</h2>
                @if ($lead)<p>{{ $lead }}</p>@endif
                {{ $slot }}
            </div>
            <a href="{{ wa_link($message) }}" target="_blank" rel="noopener noreferrer" class="wp-package-btn">{{ __('ui.cta.consult') }}</a>
        </div>
    </div>
</section>
