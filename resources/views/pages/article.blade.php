@php
    $locale = app()->getLocale();
    $title = $article->getTranslation('title', $locale);
    $excerpt = $article->getTranslation('excerpt', $locale);
    $body = $article->getTranslation('body', $locale);
@endphp

<x-layouts.app
    :title="$article->getTranslation('meta_title', $locale) ?: $title"
    :description="$article->getTranslation('meta_description', $locale) ?: $excerpt"
>
    <x-page-hero
        :title="$title"
        :lead="$excerpt"
        :crumbs="[__('ui.nav.articles') => locale_route('articles')]"
    />

    <section class="section">
        <div class="container-x grid gap-10 lg:grid-cols-[minmax(0,1fr)_18rem] lg:items-start">
            <article class="card p-7 md:p-10" data-reveal>
                <p class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-muted">
                    @if ($article->category)
                        <span class="font-semibold uppercase tracking-wider text-primary-600">{{ $article->category }}</span>
                    @endif
                    @if ($article->published_at)
                        <time datetime="{{ $article->published_at->toDateString() }}">
                            {{ $article->published_at->translatedFormat('j F Y') }}
                        </time>
                    @endif
                    <span aria-hidden="true">·</span>
                    <span>{{ __('ui.misc.reading_time', ['minutes' => $article->readingMinutes()]) }}</span>
                </p>

                <div class="prose-r mt-8">
                    {!! $body !!}
                </div>

                @if ($article->tags)
                    <div class="mt-10 border-t border-line pt-6">
                        <p class="text-xs font-semibold uppercase tracking-wider text-muted">{{ __('ui.misc.tags') }}</p>
                        <ul class="mt-3 flex flex-wrap gap-2">
                            @foreach ($article->tags as $tag)
                                <li class="rounded-full bg-paper px-3 py-1 text-xs text-ink-soft">{{ $tag }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </article>

            <aside class="card h-fit p-6" aria-label="{{ __('pages.article.share') }}">
                <h2 class="font-display text-base font-semibold text-ink">{{ __('pages.article.share') }}</h2>
                <a href="{{ wa_link() }}" target="_blank" rel="noopener noreferrer" class="btn btn-wa mt-4 w-full">
                    <x-tf-icon name="tf-fab-whatsapp" class="size-5" />
                    WhatsApp
                </a>

                @if ($article->product)
                    <div class="mt-6 border-t border-line pt-6">
                        <p class="text-xs font-semibold uppercase tracking-wider text-muted">{{ __('ui.nav.products') }}</p>
                        <a href="{{ locale_route('product', $article->product) }}" class="link-underline mt-2 block text-sm text-ink-soft">
                            {{ $article->product->getTranslation('name', $locale) }}
                        </a>
                    </div>
                @endif

                <a href="{{ locale_route('articles') }}" class="btn btn-secondary mt-6 w-full">
                    {{ __('pages.article.back_to_list') }}
                </a>
            </aside>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="section border-t border-line bg-paper">
            <div class="container-x">
                <x-section-head :title="__('ui.misc.related_articles')" />

                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    @foreach ($related as $item)
                        <div data-reveal>
                            <x-article-card :article="$item" />
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
