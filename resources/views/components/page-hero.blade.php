@props([
    'title',
    'lead' => null,
    'eyebrow' => null,
    'crumbs' => [],
    'image' => '/images/hero.jpg',
])

<section class="wp-section" style="padding:30px 0;border-bottom:1px solid #eee">
    <div class="container-x">
        <nav aria-label="Breadcrumb" class="wp-breadcrumb" style="margin-bottom:10px">
            <a href="{{ locale_route('home') }}">{{ __('ui.misc.home') }}</a>
            @foreach ($crumbs as $label => $url)
                <span aria-hidden="true"> ▸ </span>
                @if ($url)
                    <a href="{{ $url }}">{{ $label }}</a>
                @else
                    <span>{{ $label }}</span>
                @endif
            @endforeach
        </nav>

        <h1 class="wp-section-title" style="margin:0">{{ $title }}</h1>
        @if ($lead)
            <p style="margin:8px 0 0;color:var(--color-muted);max-width:760px">{{ $lead }}</p>
        @endif
    </div>
</section>
