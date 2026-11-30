@php
    $locale = app()->getLocale();
    $featured = $products->values();
    $leadProduct = $featured->shift();
    $heroLines = __('pages.home.hero.lines');
    $articleList = $articles->values();
    $leadArticle = $articleList->shift();
    $regionLogos = [
        '/images/client-randoan-18-285x300.jpg',
        '/images/client-randoan-17.jpg',
        '/images/jawa-tengah-1-285x300.jpg',
        '/images/client-randoan-15-285x300.jpg',
        '/images/client-randoan-17 (1).jpg',
        '/images/client-randoan-1.png',
    ];
    $arrow = '<svg viewBox="0 0 20 20" width="18" height="18" aria-hidden="true"><path d="M3 10h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>';
@endphp

<x-layouts.app :title="__('pages.home.hero.eyebrow')" :description="__('pages.home.hero.lead')">
    <div class="rh">
        {{-- 1. HERO --}}
        <section class="rh-hero" aria-labelledby="rh-hero-title">
            <div class="rh-hero-media" data-hero-media>
                <img src="{{ asset('/images/foto-3-1-2048x1453.jpg') }}" alt="" fetchpriority="high">
            </div>
            <div class="rh-hero-scrim"></div>
            <div class="rh-mosaic" data-mosaic aria-hidden="true"></div>

            <div class="rh-wrap rh-hero-body">
                <h1 id="rh-hero-title" class="rh-hero-title">
                    <span>{{ $heroLines[0] }}</span>
                    <span>{{ $heroLines[1] }}</span>
                    <span class="rh-indent">{{ $heroLines[2] }}</span>
                </h1>
                <div class="rh-hero-side">
                    <p>{{ __('pages.home.hero.lead') }}</p>
                    <div class="rh-actions">
                        <a class="rh-btn" href="{{ wa_link(__('ui.misc.whatsapp_general')) }}" target="_blank" rel="noopener noreferrer">{{ __('pages.home.hero.primary') }}</a>
                        <a class="rh-btn rh-btn--ghost" href="#produk">{{ __('pages.home.hero.secondary') }}</a>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. PERUSAHAAN --}}
        <section class="rh-intro rh-wrap">
            <div class="rh-intro-copy">
                <h2 class="rh-h2">{{ __('pages.home.intro.title') }}</h2>
                <p class="rh-lead">{{ __('pages.home.intro.body') }}</p>
                <ul class="rh-points">
                    @foreach (__('pages.home.intro.points') as $point)
                        <li>{{ $point }}</li>
                    @endforeach
                </ul>
            </div>
            <figure class="rh-intro-fig">
                <div class="rh-frame"><img data-parallax="0.12" src="{{ asset('/images/foto-4-1-2048x1452.jpg') }}" alt="{{ __('pages.home.intro.title') }}" loading="lazy"></div>
                <figcaption><strong>48%</strong><span>{{ __('ui.stats.local') }}</span></figcaption>
            </figure>
        </section>

        {{-- 3. PRODUK: rel horizontal yang di-pin saat scroll (desktop) --}}
        <section id="produk" class="rh-rail" data-rail>
            <header class="rh-rail-head rh-wrap">
                <div>
                    <h2 class="rh-h2">{{ __('pages.home.products.title') }}</h2>
                    <p class="rh-lead">{{ __('pages.home.products.lead') }}</p>
                </div>
                <div class="rh-rail-tools">
                    <div class="rh-progress" aria-hidden="true"><i data-progress></i></div>
                    <div class="rh-rail-nav">
                        <button type="button" class="rh-rail-btn" data-rail-prev aria-label="{{ __('ui.cta.prev') }}">
                            <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M17 10H4m5-5-5 5 5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                        </button>
                        <button type="button" class="rh-rail-btn" data-rail-next aria-label="{{ __('ui.cta.next') }}">
                            <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M3 10h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                        </button>
                    </div>
                </div>
            </header>
            <div class="rh-track" data-track>
                @if ($leadProduct)
                    <a class="rh-panel rh-panel--lead" href="{{ locale_route('product', $leadProduct) }}">
                        <span class="rh-panel-img"><img src="{{ asset($leadProduct->image) }}" alt="" loading="lazy"></span>
                        <span class="rh-panel-name">{{ $leadProduct->getTranslation('name', $locale) }}</span>
                        <span class="rh-panel-text">{{ $leadProduct->getTranslation('tagline', $locale) }}</span>
                        <span class="rh-more">{{ __('ui.cta.detail') }} {!! $arrow !!}</span>
                    </a>
                @endif
                @foreach ($featured as $product)
                    <a class="rh-panel" href="{{ locale_route('product', $product) }}">
                        <span class="rh-panel-img"><img src="{{ asset($product->image) }}" alt="" loading="lazy"></span>
                        <span class="rh-panel-name">{{ $product->getTranslation('name', $locale) }}</span>
                        <span class="rh-panel-text">{{ $product->getTranslation('tagline', $locale) }}</span>
                        <span class="rh-more">{{ __('ui.cta.detail') }} {!! $arrow !!}</span>
                    </a>
                @endforeach
                <a class="rh-panel rh-panel--end" href="{{ locale_route('products') }}">
                    <span class="rh-panel-name">{{ __('ui.cta.all_products') }}</span>
                    <span class="rh-more">{!! $arrow !!}</span>
                </a>
            </div>
        </section>

        {{-- 4. KEUNGGULAN + ANGKA --}}
        <section class="rh-why rh-wrap">
            <div class="rh-why-head">
                <h2 class="rh-h2">{{ __('pages.home.why.title') }}</h2>
                <p class="rh-lead">{{ __('pages.home.why.lead') }}</p>
            </div>
            <dl class="rh-why-list">
                @foreach (__('pages.home.why.items') as $item)
                    <div>
                        <dt>{{ $item['title'] }}</dt>
                        <dd>{{ $item['body'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        <section class="rh-stats" aria-label="{{ __('pages.home.why.title') }}">
            <div class="rh-wrap rh-stats-row">
                @foreach ($stats as $stat)
                    <div>
                        <p class="rh-stat-value"><span data-count="{{ $stat['value'] }}">{{ $stat['value'] }}</span>{{ $stat['suffix'] }}</p>
                        <p class="rh-stat-label">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- 5. PAKET WISATA: latar mangrove berparalaks, tiga tingkat paket --}}
        <section class="rh-pkg">
            <div class="rh-pkg-bg" data-parallax="0.14" style="background-image:url('{{ asset('/images/services-mangrove.jpg') }}')"></div>
            <div class="rh-wrap rh-pkg-inner">
                <div class="rh-pkg-head">
                    <h2 class="rh-h2">{{ __('pages.home.packages.title') }}</h2>
                    <p class="rh-lead">{{ __('pages.home.packages.lead') }}</p>
                </div>
                <div class="rh-pkg-list">
                    @foreach (config('randoan.packages') as $package)
                        <article class="rh-pkg-row">
                            <span class="rh-pkg-code">{{ str_pad((string) $package['code'], 2, '0', STR_PAD_LEFT) }}</span>
                            <div>
                                <h3>{{ $package['name'] }}</h3>
                                <p>{{ implode(', ', $package['includes'][$locale]) }}</p>
                            </div>
                            <p class="rh-pkg-price">IDR {{ number_format($package['price'], 0, ',', '.') }}</p>
                            <a class="rh-btn" href="{{ wa_link(__('ui.misc.whatsapp_package', ['package' => $package['name']])) }}" target="_blank" rel="noopener noreferrer">{{ __('ui.cta.booking') }}</a>
                        </article>
                    @endforeach
                </div>
                <p class="rh-note">{{ __('pages.home.packages.note') }}</p>
            </div>
        </section>

        {{-- 6. GALERI: tiga kolom dengan kecepatan scroll berbeda --}}
        <section class="rh-gallery rh-wrap">
            <header class="rh-sec-head">
                <div>
                    <h2 class="rh-h2">{{ __('pages.home.gallery.title') }}</h2>
                    <p class="rh-lead">{{ __('pages.home.gallery.lead') }}</p>
                </div>
                <a class="rh-textlink" href="{{ locale_route('gallery') }}">{{ __('ui.cta.all_gallery') }} {!! $arrow !!}</a>
            </header>
            @php $shots = $gallery->take(8)->values(); @endphp
            <div class="rh-gallery-cols">
                @foreach ([0, 1, 2] as $col)
                    <div class="rh-gcol" data-col="{{ [-6, 8, -12][$col] }}">
                        @foreach ($shots as $i => $item)
                            @if ($i % 3 === $col)
                                <img src="{{ asset($item->image) }}" alt="{{ $item->getTranslation('alt', $locale) }}" loading="lazy">
                            @endif
                        @endforeach
                    </div>
                @endforeach
            </div>
        </section>

        {{-- 7. KLIEN: marquee wilayah --}}
        <section class="rh-clients" aria-labelledby="rh-clients-title">
            <header class="rh-wrap rh-sec-head">
                <div>
                    <h2 id="rh-clients-title" class="rh-h2">{{ __('pages.home.clients.title') }}</h2>
                    <p class="rh-lead">{{ __('pages.home.clients.lead') }}</p>
                </div>
                <a class="rh-textlink" href="{{ locale_route('clients') }}">{{ __('ui.nav.clients') }} {!! $arrow !!}</a>
            </header>
            <div class="rh-marquee">
                @foreach ([0, 1] as $copy)
                    <ul class="rh-marquee-row" @if ($copy) aria-hidden="true" @endif>
                        @foreach (array_slice($regions, 0, 6) as $index => $region)
                            <li>
                                <img src="{{ asset($regionLogos[$index] ?? '/images/client-randoan-1.png') }}" alt="" loading="lazy">
                                <span>{{ $region['province'][$locale] }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endforeach
            </div>
        </section>

        {{-- 8. ARTIKEL: satu utama, sisanya daftar --}}
        <section class="rh-articles rh-wrap">
            <header class="rh-sec-head">
                <div>
                    <h2 class="rh-h2">{{ __('pages.home.articles.title') }}</h2>
                    <p class="rh-lead">{{ __('pages.home.articles.lead') }}</p>
                </div>
                <a class="rh-textlink" href="{{ locale_route('articles') }}">{{ __('ui.cta.all_articles') }} {!! $arrow !!}</a>
            </header>
            <div class="rh-articles-grid">
                @if ($leadArticle)
                    <article class="rh-art rh-art--lead">
                        <a href="{{ locale_route('article', $leadArticle) }}">
                            <span class="rh-art-img"><img src="{{ asset($leadArticle->image ?: '/images/1.jpg') }}" alt="" loading="lazy"></span>
                            <span class="rh-art-meta"><time>{{ $leadArticle->published_at?->translatedFormat('F j, Y') }}</time><span>{{ __('ui.misc.reading_time', ['minutes' => $leadArticle->readingMinutes()]) }}</span></span>
                            <h3>{{ $leadArticle->getTranslation('title', $locale) }}</h3>
                            <p>{{ $leadArticle->getTranslation('excerpt', $locale) }}</p>
                        </a>
                    </article>
                @endif
                <div class="rh-art-list">
                    @foreach ($articleList as $article)
                        <article class="rh-art">
                            <a href="{{ locale_route('article', $article) }}">
                                <span class="rh-art-meta"><time>{{ $article->published_at?->translatedFormat('F j, Y') }}</time><span>{{ __('ui.misc.reading_time', ['minutes' => $article->readingMinutes()]) }}</span></span>
                                <h3>{{ $article->getTranslation('title', $locale) }}</h3>
                                <p>{{ $article->getTranslation('excerpt', $locale) }}</p>
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    </div>

    <x-cta-band :title="__('pages.home.cta.title')" :lead="__('pages.home.cta.lead')" />
</x-layouts.app>
