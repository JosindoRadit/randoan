@props([
    'region' => null,
    'areaName' => null,
    'provinceName' => null,
    'provinceSlug' => null,
    'areaSlug' => null,
    'docs' => null,
])

@php
    $locale = app()->getLocale();
@endphp

<x-layouts.app :title="$areaName" :description="__('pages.client-area.lead')">
    <x-page-hero :title="$areaName" :lead="__('pages.client-area.lead')" />

    <section class="section">
        <div class="container-x">
            <nav class="mb-6 text-sm text-muted">
                <a href="{{ route($locale.'.clients') }}" class="hover:text-primary-600">{{ __('pages.clients.title') }}</a>
                <span class="mx-2">/</span>
                <span>{{ $provinceName }}</span>
                <span class="mx-2">/</span>
                <span class="text-ink">{{ $areaName }}</span>
            </nav>

            @if ($docs)
                <div class="grid gap-8 lg:grid-cols-2">
                    @if (!empty($docs['photo']))
                        <div class="overflow-hidden rounded-2xl bg-paper">
                            <img src="{{ asset($docs['photo']) }}" alt="{{ $areaName }}" class="h-full w-full object-cover">
                        </div>
                    @endif

                    <div>
                        <h2 class="font-display text-2xl font-bold text-ink">{{ $areaName }}</h2>
                        <p class="mt-1 text-sm text-muted">{{ $provinceName }}</p>

                        <dl class="mt-6 space-y-4">
                            <div>
                                <dt class="text-xs uppercase tracking-wide text-muted">{{ __('pages.client-area.client') }}</dt>
                                <dd class="mt-1 text-ink">{{ $docs['client'][$locale] ?? $docs['client'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs uppercase tracking-wide text-muted">{{ __('pages.client-area.product') }}</dt>
                                <dd class="mt-1 text-ink">{{ $docs['product'][$locale] ?? $docs['product'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs uppercase tracking-wide text-muted">{{ __('pages.client-area.year') }}</dt>
                                <dd class="mt-1 text-ink">{{ $docs['year'] }}</dd>
                            </div>
                        </dl>

                        @if (!empty($docs['description']))
                            <p class="mt-6 text-sm leading-relaxed text-ink-soft">
                                {{ $docs['description'][$locale] ?? $docs['description'] }}
                            </p>
                        @endif
                    </div>
                </div>
            @else
                <div class="card p-10 text-center">
                    <p class="font-display text-lg font-semibold text-ink">{{ __('pages.client-area.coming_soon') }}</p>
                    <p class="mt-2 text-sm text-muted">{{ __('pages.client-area.coming_soon_note') }}</p>
                    <a href="{{ route($locale.'.contact') }}" class="mt-4 inline-block text-sm font-medium text-primary-600 hover:text-primary-700">
                        {{ __('pages.client-area.contact_cta') }} →
                    </a>
                </div>
            @endif
        </div>
    </section>

    <x-cta-band :title="__('pages.home.cta.title')" :lead="__('pages.home.cta.lead')" />
</x-layouts.app>