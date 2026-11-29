<x-layouts.app :title="__('pages.vision.title')" :description="__('pages.vision.lead')">
    <x-page-hero :title="__('pages.vision.title')" :lead="__('pages.vision.lead')" :crumbs="[__('ui.nav.about') => null]" />

    <section class="section">
        <div class="container-x grid gap-6 lg:grid-cols-2">
            <div class="card p-7 md:p-9" data-reveal>
                <p class="eyebrow">{{ __('pages.vision.vision_label') }}</p>
                <p class="mt-4 font-display text-2xl font-semibold leading-snug text-ink md:text-3xl">
                    {{ __('pages.vision.vision') }}
                </p>
            </div>

            <div class="card p-7 md:p-9" data-reveal>
                <p class="eyebrow">{{ __('pages.vision.mission_label') }}</p>
                <ol class="mt-4 space-y-4">
                    @foreach (__('pages.vision.mission') as $item)
                        <li class="flex gap-3 text-sm leading-relaxed text-ink-soft">
                            <span class="grid size-7 shrink-0 place-items-center rounded-full bg-primary-50 font-display text-xs font-bold text-primary-600">
                                {{ str_pad((string) ($loop->index + 1), 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    <x-cta-band :title="__('pages.home.cta.title')" :lead="__('pages.home.cta.lead')" />
</x-layouts.app>
