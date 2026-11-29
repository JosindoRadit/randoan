@props([
    'eyebrow' => null,
    'title' => null,
    'lead' => null,
    'center' => false,
])

<div {{ $attributes }} style="max-width:760px;@if ($center) margin:0 auto;text-align:center;@endif">
    @if ($eyebrow)
        <p class="eyebrow">{{ $eyebrow }}</p>
    @endif
    @if ($title)
        <h2 class="wp-section-title">{{ $title }}</h2>
    @endif
    @if ($lead)
        <p style="margin:6px 0 0;color:var(--color-muted)">{{ $lead }}</p>
    @endif
    {{ $slot }}
</div>
