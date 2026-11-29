<x-layouts.app :title="__('pages.history.title')" :description="__('pages.history.lead')">
    <x-page-hero :title="__('pages.history.title')" :lead="__('pages.history.lead')" :crumbs="[__('ui.nav.about') => null]" />

    <section class="section">
        <div class="container-x grid gap-12 lg:grid-cols-[minmax(0,1fr)_20rem]">
            <div class="prose-r max-w-3xl">
                @foreach (__('pages.history.paragraphs') as $paragraph)
                    @if ($loop->index === 3)
                        <blockquote class="my-8 border-l-4 border-primary-600 pl-5 font-display text-xl leading-relaxed text-ink">
                            {{ $paragraph }}
                        </blockquote>
                    @else
                        <p>{{ $paragraph }}</p>
                    @endif
                @endforeach
            </div>

            <aside class="card h-fit p-6" aria-label="{{ __('ui.nav.about') }}">
                <h2 class="font-display text-base font-semibold text-ink">{{ __('ui.nav.about') }}</h2>
                <dl class="mt-4 space-y-4">
                    @foreach (__('pages.history.facts') as $fact)
                        <div class="border-t border-line pt-4 first:border-0 first:pt-0">
                            <dt class="text-xs uppercase tracking-wider text-muted">{{ $fact['label'] }}</dt>
                            <dd class="mt-1 font-medium text-ink">{{ $fact['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </aside>
        </div>
    </section>

    <x-cta-band :title="__('pages.home.cta.title')" :lead="__('pages.home.cta.lead')" />
</x-layouts.app>
