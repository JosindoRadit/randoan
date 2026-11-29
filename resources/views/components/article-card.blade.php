@props(['article'])

@php
    $locale = app()->getLocale();
    $title = $article->getTranslation('title', $locale);
    $excerpt = $article->getTranslation('excerpt', $locale);
@endphp

<article class="wp-article" data-reveal>
    <a href="{{ locale_route('article', $article) }}" tabindex="-1" aria-hidden="true">
        <img src="{{ asset($article->image ?: '/images/1.jpg') }}" alt="{{ $title }}" loading="lazy" style="width:100%;aspect-ratio:16/10;object-fit:cover">
    </a>
    <p class="wp-article-date">
        @if ($article->published_at)
            {{ $article->published_at->translatedFormat('F j, Y') }}
        @endif
    </p>
    <h3><a href="{{ locale_route('article', $article) }}">{{ $title }}</a></h3>
    @if ($excerpt)
        <p style="margin:8px 0 0;color:var(--color-muted);font-size:13px">{{ $excerpt }}</p>
    @endif
</article>
