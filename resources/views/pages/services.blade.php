@php
    $locale = app()->getLocale();
@endphp

<x-layouts.app :title="__('pages.services.title')" :description="__('pages.services.lead')">
    <x-page-hero :title="__('pages.services.title')" :lead="__('pages.services.lead')" />

    <section class="section">
        <div class="container-x grid gap-10 lg:grid-cols-2 lg:items-center">
            <div data-reveal>
                <x-media src="/images/services-mangrove.jpg" :alt="__('pages.services.intro_title')" ratio="5 / 4" class="rounded-[var(--radius-card)]" />
            </div>

            <div data-reveal>
                <x-section-head :title="__('pages.services.intro_title')" :lead="__('pages.services.intro')" />

                <div class="mt-8 grid gap-6 sm:grid-cols-3">
                    @foreach (config('randoan.packages') as $package)
                        <div @class([
                            'rounded-[var(--radius-card)] border border-line bg-white p-5',
                            'border-primary-600 ring-1 ring-primary-600' => $loop->index === 1,
                        ])>
                            <p class="text-xs font-semibold uppercase tracking-wider text-primary-600">{{ $package['code'] }}</p>
                            <h3 class="mt-1 font-display text-lg font-semibold text-ink">{{ $package['name'] }}</h3>
                            <p class="mt-2 font-display font-bold text-ink">{{ idr($package['price']) }}</p>
                            <p class="mt-1 text-xs leading-relaxed text-muted">
                                {{ implode(', ', $package['includes'][$locale]) }}
                            </p>
                        </div>
                    @endforeach
                </div>

                <p class="mt-5 text-xs text-muted">{{ __('pages.home.packages.note') }}</p>
            </div>
        </div>
    </section>

    <section class="section border-y border-line bg-paper">
        <div class="container-x">
            <x-section-head :title="__('pages.services.steps_title')" center />

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (config('randoan.service_steps') as $step)
                    <div class="card p-6" data-reveal>
                        <span class="grid size-9 place-items-center rounded-lg bg-primary-50 font-display text-xs font-bold text-primary-600">
                            {{ str_pad((string) ($loop->index + 1), 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <h3 class="mt-4 font-display text-base font-semibold text-ink">{{ $step['title'][$locale] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-muted">{{ $step['body'][$locale] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta-band :title="__('pages.services.custom_title')" :lead="__('pages.services.custom_body')" />
</x-layouts.app>
