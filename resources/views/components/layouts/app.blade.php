@props([
    'title' => null,
    'description' => null,
    'image' => '/images/og.jpg',
])

@php
    $locale = app()->getLocale();
    $isHome = request()->routeIs('*.home');
    $brand = config('randoan.brand');
    $pageTitle = $title ? $title.' — '.$brand : $brand.' — '.__('ui.tagline');
    $metaDescription = $description ?? __('ui.tagline');
    $productsNav = \App\Models\Product::published()->orderBy('sort_order')->get();
    $footerArticles = \App\Models\Article::published()->latest('published_at')->take(2)->get();
@endphp

<!DOCTYPE html>
<html lang="{{ $locale }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Raleway:wght@400;500;600&display=swap" rel="stylesheet">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ url()->current() }}">

    @foreach (config('randoan.locales') as $alt)
        <link rel="alternate" hreflang="{{ $alt }}" href="{{ switch_locale_url($alt) }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ switch_locale_url('id') }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $brand }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset($image) }}">
    <meta property="og:locale" content="{{ $locale === 'id' ? 'id_ID' : 'en_US' }}">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="/images/logo.png" sizes="any">
    <link rel="apple-touch-icon" href="/images/logo.png">

    @vite(['resources/css/app.css', 'resources/css/home.css', 'resources/js/app.js', 'resources/js/home.js'])
    @livewireStyles

    <script type="application/ld+json">
        {!! json_encode([
            '@'.'context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $brand,
            'url' => url('/'),
            'logo' => asset('/images/logo.png'),
            'email' => config('randoan.email'),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Jl. Raya Wanasri, Kemandoran, Jambusari',
                'addressLocality' => 'Cilacap',
                'addressRegion' => 'Jawa Tengah',
                'postalCode' => '53252',
                'addressCountry' => 'ID',
            ],
            'sameAs' => array_values(config('randoan.social')),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>

    @stack('head')
</head>
<body id="top" class="bg-white font-sans text-ink antialiased">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:bg-primary-600 focus:px-4 focus:py-2 focus:text-white">
        {{ __('ui.misc.skip_to_content') }}
    </a>

    <header class="{{ $isHome ? 'site-header--overlay' : '' }}" x-data="{ navOpen: false }">
        <div class="wp-top">
            <div class="container-x wp-top-inner">
                <a href="{{ locale_route('home') }}" class="wp-logo" aria-label="{{ $brand }}">
                    <img src="{{ asset('/images/logo.png') }}" alt="{{ $brand }}">
                </a>
                <div class="wp-top-meta">
                    @foreach (config('randoan.locales') as $alt)
                        <a href="{{ switch_locale_url($alt) }}" hreflang="{{ $alt }}" @if ($alt === $locale) style="font-weight:700;color:var(--color-primary-600)" @endif>{{ strtoupper($alt) }}</a>
                        @if (! $loop->last)<span class="sep">|</span>@endif
                    @endforeach
                </div>
            </div>
        </div>

        <div class="wp-navbar">
            <div class="container-x wp-nav-inner">
                <button type="button" class="wp-nav-toggle" @click="navOpen = ! navOpen" :aria-expanded="navOpen" aria-controls="wp-main-nav">
                    {{ __('ui.nav.menu') }} ☰
                </button>

                <ul id="wp-main-nav" class="wp-nav" :class="navOpen ? 'is-open' : ''" aria-label="{{ __('ui.nav.menu') }}">
                    <li><a href="{{ locale_route('home') }}">{{ __('ui.nav.home') }}</a></li>
                    <li>
                        <button type="button">{{ __('ui.nav.about') }}</button>
                        <div class="wp-dropdown">
                            <a href="{{ locale_route('history') }}">{{ __('ui.nav.history') }}</a>
                            <a href="{{ locale_route('vision') }}">{{ __('ui.nav.vision') }}</a>
                            <a href="{{ locale_route('structure') }}">{{ __('ui.nav.structure') }}</a>
                        </div>
                    </li>
                    <li>
                        <button type="button">{{ __('ui.nav.products') }}</button>
                        <div class="wp-dropdown">
                            <a href="{{ locale_route('products') }}">{{ __('ui.cta.all_products') }}</a>
                            @foreach ($productsNav as $navProduct)
                                <a href="{{ locale_route('product', $navProduct) }}">{{ $navProduct->getTranslation('name', $locale) }}</a>
                            @endforeach
                        </div>
                    </li>
                    <li><a href="{{ locale_route('services') }}">{{ __('ui.nav.services') }}</a></li>
                    <li><a href="{{ locale_route('gallery') }}">{{ __('ui.nav.gallery') }}</a></li>
                    <li><a href="{{ locale_route('articles') }}">{{ __('ui.nav.articles') }}</a></li>
                    <li><a href="{{ locale_route('clients') }}">{{ __('ui.nav.clients') }}</a></li>
                    <li><a href="{{ locale_route('contact') }}" class="wp-nav-cta">{{ __('ui.nav.contact') }}</a></li>
                </ul>

                <a href="{{ locale_route('articles') }}" class="wp-search" aria-label="{{ __('ui.nav.articles') }}">
                    <x-tf-icon name="tf-ti-search" class="size-[18px]" />
                </a>
            </div>
        </div>
    </header>

    <main id="main">
        {{ $slot }}
    </main>

    <footer class="wp-footer">
        <div class="container-x">
            <div class="wp-footer-main">
                <div>
                    <p>&copy;2023 {{ $brand }}. All Rights Reserved. Published by <a href="https://www.randoan.com">www.randoan.com</a></p>
                    <div class="wp-footer-social">
                        <a href="{{ config('randoan.social.instagram') }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><x-tf-icon name="tf-la-instagram" class="size-4" /></a>
                        <a href="{{ config('randoan.social.facebook') }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><x-tf-icon name="tf-la-facebook-f" class="size-4" /></a>
                    </div>
                </div>

                <div>
                    <h2>About</h2>
                    <p>{{ __('ui.tagline') }}</p>
                    <p>{{ __('pages.home.intro.body') }}</p>
                    <p><a href="{{ config('randoan.social.instagram') }}" target="_blank" rel="noopener noreferrer">Instagram</a></p>
                </div>

                <div>
                    <h2>Contact</h2>
                    <p>
                        <a href="{{ config('randoan.maps_link') }}" target="_blank" rel="noopener noreferrer">{{ config('randoan.address.'.$locale) }}</a>
                    </p>
                    @foreach (config('randoan.whatsapp') as $line)
                        <p><a href="{{ wa_link(null, $line['number']) }}" target="_blank" rel="noopener noreferrer">{{ $line['display'] }}</a></p>
                    @endforeach
                    <p><a href="mailto:{{ config('randoan.email') }}">{{ config('randoan.email') }}</a></p>
                </div>

                <div>
                    <h2>News</h2>
                    @foreach ($footerArticles as $footerArticle)
                        <div class="wp-footer-news">
                            <img src="{{ asset($footerArticle->image ?: '/images/1.jpg') }}" alt="">
                            <a href="{{ locale_route('article', $footerArticle) }}">{{ $footerArticle->getTranslation('title', $locale) }}</a>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="wp-footer-bottom">
                &copy; {{ now()->year }} {{ $brand }}. All Rights Reserved.
            </div>
        </div>
    </footer>

    <div role="region" aria-label="{{ __('ui.footer.contact_title') }}">
        <a href="{{ wa_link() }}" target="_blank" rel="noopener noreferrer" class="wp-float-wa" aria-label="{{ __('ui.cta.consult') }}">
            <i aria-hidden="true"><x-tf-icon name="tf-fab-whatsapp" class="size-[15px]" /></i><span>Hubungi Kami</span>
        </a>
        <a href="#top" class="wp-float-up" aria-label="Back to top">↑</a>
    </div>

    @livewireScripts
    @stack('scripts')
</body>
</html>
