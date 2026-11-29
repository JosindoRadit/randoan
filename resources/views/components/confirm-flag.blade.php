@props(['label' => null])

<div class="confirm-flag" role="note">
    <x-heroicon-o-exclamation-triangle class="mt-0.5 size-4 shrink-0" aria-hidden="true" />
    <span>
        @if ($label)
            <strong class="font-semibold">{{ $label }}</strong>
        @endif
        {{ $slot }}
    </span>
</div>
