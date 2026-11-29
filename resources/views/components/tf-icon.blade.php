@props(['name'])

<svg {{ $attributes }} fill="currentColor" aria-hidden="true">
    <use href="/icons.svg#{{ $name }}"></use>
</svg>
