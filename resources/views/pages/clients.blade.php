@php
    $locale = app()->getLocale();
    $areaCount = collect($regions)->sum(fn (array $region): int => count($region['areas']));
@endphp

<x-layouts.app :title="__('pages.clients.title')" :description="__('pages.clients.lead')">
    <x-page-hero :title="__('pages.clients.title')" :lead="__('pages.clients.lead')" />

    <section class="section">
        <div class="container-x">
            <div class="grid gap-4 sm:grid-cols-2" data-reveal>
                <div class="card p-6">
                    <p class="font-display text-3xl font-bold text-primary-600">{{ count($regions) }}</p>
                    <p class="mt-1 text-sm text-muted">{{ __('pages.clients.coverage_label') }}</p>
                </div>
                <div class="card p-6">
                    <p class="font-display text-3xl font-bold text-primary-600">{{ $areaCount }}</p>
                    <p class="mt-1 text-sm text-muted">{{ __('pages.clients.areas_label') }}</p>
                </div>
            </div>

            <p class="mt-6 text-sm leading-relaxed text-muted">{{ __('pages.clients.note') }}</p>

            <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($regions as $region)
                    <div class="card p-6" data-reveal>
                        <h2 class="font-display text-base font-semibold text-ink">
                            {{ $region['province'][$locale] }}
                        </h2>
                        @if ($region['areas'])
                            <ul class="mt-4 flex flex-wrap gap-2">
                                @foreach ($region['areas'] as $area)
                                    @php
                                        $provinceSlug = Illuminate\Support\Str::slug($region['province']['id']);
                                        $areaSlug = Illuminate\Support\Str::slug($area);
                                    @endphp
                                    <li>
                                        <a href="{{ route($locale.'.client-area', ['province' => $provinceSlug, 'area' => $areaSlug]) }}"
                                           class="inline-block rounded-full bg-paper px-3 py-1 text-xs text-ink-soft transition hover:bg-primary-50 hover:text-primary-600">
                                            {{ $area }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta-band :title="__('pages.home.cta.title')" :lead="__('pages.home.cta.lead')" />
</x-layouts.app>