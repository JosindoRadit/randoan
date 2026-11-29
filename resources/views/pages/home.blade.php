@php
    $locale = app()->getLocale();
    $id = $locale === 'id';
    $featured = $products->values();
    $leadProduct = $featured->shift();
    $heroLines = __('pages.home.hero.lines');
    $regionLogos = [
        '/images/client-randoan-18-285x300.jpg',
        '/images/client-randoan-17.jpg',
        '/images/jawa-tengah-1-285x300.jpg',
        '/images/client-randoan-15-285x300.jpg',
        '/images/client-randoan-17 (1).jpg',
        '/images/client-randoan-1.png',
    ];
@endphp

<x-layouts.app :title="__('pages.home.hero.eyebrow')" :description="__('pages.home.hero.lead')">
    <section class="wp-home-hero" aria-labelledby="home-hero-title">
        <img class="wp-home-hero-media" src="{{ asset('/images/foto-3-1-2048x1453.jpg') }}" alt="" aria-hidden="true" fetchpriority="high">
        <div class="container-x wp-home-hero-inner">
            <p class="wp-home-hero-eyebrow">{{ __('pages.home.hero.eyebrow') }}</p>
            <h1 id="home-hero-title" class="wp-home-hero-title">
                <span class="title-lead">{{ $heroLines[0] }}</span>
                <span class="title-small">{{ $heroLines[1] }}</span>
                <span class="title-accent">{{ $heroLines[2] }}</span>
            </h1>
            <p class="wp-home-hero-lead">{{ __('pages.home.hero.lead') }}</p>
            <div class="wp-home-hero-actions">
                <a class="btn btn-hero-primary" href="{{ wa_link(__('ui.misc.whatsapp_general')) }}" target="_blank" rel="noopener noreferrer">{{ __('pages.home.hero.primary') }}</a>
                <a class="btn btn-secondary" href="#produk">{{ __('pages.home.hero.secondary') }}</a>
            </div>
            <p class="wp-home-hero-badge">{{ __('pages.home.hero.badge') }}</p>
        </div>
    </section>

    <section class="wp-section">
        <div class="container-x wp-intro-grid">
            <div class="wp-intro-media">
                <img src="{{ asset('/images/foto-4-1-2048x1452.jpg') }}" alt="{{ __('pages.home.intro.title') }}" loading="lazy">
            </div>
            <div>
                <p class="eyebrow">{{ __('ui.nav.about') }}</p>
                <x-section-head :title="__('pages.home.intro.title')" :lead="__('pages.home.intro.body')" />
                <ul class="wp-intro-points">
                    @foreach (__('pages.home.intro.points') as $point)
                        <li>{{ $point }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <section id="produk" class="wp-section wp-section-gray">
        <div class="container-x">
            <x-section-head :title="__('pages.home.products.title')" :lead="__('pages.home.products.lead')" />
            @if ($leadProduct)
                <article class="wp-product-feature">
                    <img src="{{ asset($leadProduct->image) }}" alt="{{ $leadProduct->getTranslation('name', $locale) }}" loading="lazy">
                    <div class="wp-product-feature-copy">
                        <p class="eyebrow">{{ __('ui.misc.category') }}</p>
                        <h3>{{ $leadProduct->getTranslation('name', $locale) }}</h3>
                        <p>{{ $leadProduct->getTranslation('tagline', $locale) }}</p>
                        <a class="btn btn-primary" href="{{ locale_route('product', $leadProduct) }}">{{ __('ui.cta.detail') }}</a>
                    </div>
                </article>
            @endif
            <div class="wp-grid-3">
                @foreach ($featured as $product)
                    <article class="wp-card">
                        <a href="{{ locale_route('product', $product) }}" tabindex="-1" aria-hidden="true">
                            <img src="{{ asset($product->image) }}" alt="{{ $product->getTranslation('name', $locale) }}" loading="lazy">
                        </a>
                        <h3>{{ $product->getTranslation('name', $locale) }}</h3>
                        <p>{{ $product->getTranslation('tagline', $locale) }}</p>
                        <a class="wp-card-more" href="{{ locale_route('product', $product) }}">
                            <span>{{ __('ui.cta.detail') }}</span><x-tf-icon name="tf-fas-arrow-circle-right" class="size-[18px] text-primary-600" />
                        </a>
                    </article>
                @endforeach
            </div>
            <p style="margin-top:28px"><a class="wp-package-btn" href="{{ locale_route('products') }}">{{ __('ui.cta.all_products') }}</a></p>
        </div>
    </section>

    <section class="wp-section">
        <div class="container-x">
            <x-section-head :title="__('pages.home.why.title')" :lead="__('pages.home.why.lead')" />
            <div class="wp-why-grid">
                @foreach (__('pages.home.why.items') as $item)
                    <div class="wp-why-item">
                        <h3>{{ $item['title'] }}</h3>
                        <p>{{ $item['body'] }}</p>
                    </div>
                @endforeach
            </div>
            <div class="wp-stats">
                @foreach ($stats as $stat)
                    <div>
                        <p class="wp-stat-value">{{ $stat['value'] }}{{ $stat['suffix'] }}</p>
                        <p class="wp-stat-label">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="wp-section wp-section-gray">
        <div class="container-x wp-service-grid">
            <div class="wp-service-media" style="background-image: url('{{ asset('/images/services-mangrove.jpg') }}')" role="img" aria-label="{{ __('pages.home.packages.title') }}"></div>
            <div>
                <p class="eyebrow">{{ __('ui.nav.services') }}</p>
                <x-section-head :title="__('pages.home.packages.title')" :lead="__('pages.home.packages.lead')" />
                <div class="wp-packages">
                    @foreach (config('randoan.packages') as $package)
                        <article class="wp-package">
                            <span class="wp-package-icon" aria-hidden="true"></span>
                            <h3>{{ str_pad((string) $package['code'], 2, '0', STR_PAD_LEFT) }}. {{ $package['name'] }}</h3>
                            <p class="wp-package-price">IDR. {{ number_format($package['price'], 0, ',', '.') }}</p>
                            <p class="wp-package-desc">{{ implode(', ', $package['includes'][$locale]) }}</p>
                            <a class="wp-package-btn" href="{{ wa_link(__('ui.misc.whatsapp_package', ['package' => $package['name']])) }}" target="_blank" rel="noopener noreferrer">{{ __('ui.cta.booking') }}</a>
                        </article>
                    @endforeach
                </div>
                <p style="margin-top:18px;font-size:12px;color:var(--color-muted)">{{ __('pages.home.packages.note') }}</p>
            </div>
        </div>
    </section>

    <section class="wp-section">
        <div class="container-x">
            <x-section-head :title="__('pages.home.gallery.title')" :lead="__('pages.home.gallery.lead')" />
            <div class="wp-gallery">
                @foreach ($gallery->take(8) as $item)
                    <img src="{{ asset($item->image) }}" alt="{{ $item->getTranslation('alt', $locale) }}" loading="lazy">
                @endforeach
            </div>
            <p style="margin-top:24px"><a class="wp-package-btn" href="{{ locale_route('gallery') }}">{{ __('ui.cta.all_gallery') }}</a></p>
        </div>
    </section>

    <section class="wp-section wp-section-gray">
        <div class="container-x">
            <x-section-head :title="__('pages.home.clients.title')" :lead="__('pages.home.clients.lead')" />
            <div class="wp-region-grid">
                @foreach (array_slice($regions, 0, 6) as $index => $region)
                    <div class="wp-region">
                        <img src="{{ asset($regionLogos[$index] ?? '/images/client-randoan-1.png') }}" alt="{{ $region['province'][$locale] }}" loading="lazy">
                        <span>{{ strtoupper($region['province'][$locale]) }}</span>
                    </div>
                @endforeach
            </div>
            <p style="margin-top:24px"><a class="wp-package-btn" href="{{ locale_route('clients') }}">{{ __('ui.nav.clients') }}</a></p>
        </div>
    </section>

    <section class="wp-section">
        <div class="container-x">
            <x-section-head :title="__('pages.home.articles.title')" :lead="__('pages.home.articles.lead')" />
            <div class="wp-articles">
                @foreach ($articles as $article)
                    @php $articleTitle = $article->getTranslation('title', $locale); @endphp
                    <article class="wp-article">
                        <a href="{{ locale_route('article', $article) }}" tabindex="-1" aria-hidden="true">
                            <img src="{{ asset($article->image ?: '/images/1.jpg') }}" alt="{{ $articleTitle }}" loading="lazy" style="width:100%;aspect-ratio:16/10;object-fit:cover">
                        </a>
                        <p class="wp-article-date">{{ $article->published_at?->translatedFormat('F j, Y') }} · {{ __('ui.misc.reading_time', ['minutes' => $article->readingMinutes()]) }}</p>
                        <h3><a href="{{ locale_route('article', $article) }}">{{ $articleTitle }}</a></h3>
                        <p class="wp-article-excerpt">{{ $article->getTranslation('excerpt', $locale) }}</p>
                    </article>
                @endforeach
            </div>
            <p style="margin-top:28px"><a class="wp-package-btn" href="{{ locale_route('articles') }}">{{ __('ui.cta.all_articles') }}</a></p>
        </div>
    </section>

    <x-cta-band :title="__('pages.home.cta.title')" :lead="__('pages.home.cta.lead')" />
</x-layouts.app>
