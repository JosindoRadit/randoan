@props([
    'src' => null,
    'alt' => '',
    'ratio' => '4 / 3',
    'eager' => false,
    'contain' => false,
])

@php
    $exists = $src && is_file(public_path(ltrim($src, '/')));
@endphp

<div {{ $attributes->class(['relative overflow-hidden bg-paper']) }} style="aspect-ratio: {{ $ratio }}">
    @if ($exists)
        <img
            src="{{ asset($src) }}"
            alt="{{ $alt }}"
            loading="{{ $eager ? 'eager' : 'lazy' }}"
            decoding="async"
            @if ($eager) fetchpriority="high" @endif
            class="absolute inset-0 h-full w-full {{ $contain ? 'object-contain' : 'object-cover' }}"
        >
    @else
        <div class="absolute inset-0 flex flex-col items-center justify-center gap-2 text-muted" role="img" aria-label="{{ $alt ?: __('ui.misc.image_missing') }}">
            <x-heroicon-o-photo class="size-7 opacity-40" aria-hidden="true" />
            <span class="px-4 text-center text-xs leading-tight">{{ __('ui.misc.image_missing') }}</span>
        </div>
    @endif
</div>
