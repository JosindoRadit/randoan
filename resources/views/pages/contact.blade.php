@php
    $locale = app()->getLocale();
@endphp

<x-layouts.app :title="__('pages.contact.title')" :description="__('pages.contact.lead')">
    <x-page-hero :title="__('pages.contact.title')" :lead="__('pages.contact.lead')" />

    <section class="section">
        <div class="container-x grid gap-10 lg:grid-cols-2">
            <div class="card p-7 md:p-9" data-reveal>
                <h2 class="font-display text-xl font-semibold text-ink">{{ __('pages.contact.reach_title') }}</h2>
                <p class="mt-3 text-sm leading-relaxed text-muted">{{ __('pages.contact.reach_body') }}</p>

                <dl class="mt-8 space-y-6">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-muted">{{ __('pages.contact.phone_label') }}</dt>
                        <dd class="mt-2 space-y-2">
                            @foreach (config('randoan.whatsapp') as $line)
                                <a
                                    href="{{ wa_link(null, $line['number']) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="flex items-center gap-3 rounded-xl border border-line px-4 py-3 transition hover:border-primary-300"
                                >
                                    <span class="grid size-9 place-items-center rounded-full bg-whatsapp/10 text-whatsapp">
                                        <x-tf-icon name="tf-fab-whatsapp" class="size-4" />
                                    </span>
                                    <span>
                                        <span class="block text-sm font-medium text-ink">{{ $line['display'] }}</span>
                                        <span class="block text-xs text-muted">{{ $line['label'][$locale] }}</span>
                                    </span>
                                </a>
                            @endforeach
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-muted">{{ __('pages.contact.email_label') }}</dt>
                        <dd class="mt-2">
                            <a href="mailto:{{ config('randoan.email') }}" class="link-underline text-sm text-ink-soft">
                                {{ config('randoan.email') }}
                            </a>
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-muted">{{ __('pages.contact.address_label') }}</dt>
                        <dd class="mt-2 text-sm leading-relaxed text-ink-soft">{{ config('randoan.address.'.$locale) }}</dd>
                    </div>

                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-muted">{{ __('pages.contact.hours_label') }}</dt>
                        <dd class="mt-2 text-sm text-ink-soft">{{ __('pages.contact.hours') }}</dd>
                    </div>
                </dl>
            </div>

            <div data-reveal>
                <livewire:quotation-form />
            </div>
        </div>
    </section>

    <section class="pb-16 sm:pb-24">
        <div class="container-x">
            <h2 class="font-display text-xl font-semibold text-ink">{{ __('pages.contact.map_label') }}</h2>
            <div class="mt-5 overflow-hidden rounded-[var(--radius-card)] border border-line">
                <iframe
                    src="{{ config('randoan.maps_embed') }}"
                    title="{{ __('pages.contact.map_label') }}"
                    class="h-80 w-full"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                ></iframe>
            </div>
            <a href="{{ config('randoan.maps_link') }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary mt-5">
                {{ __('ui.cta.view_map') }}
            </a>
        </div>
    </section>
</x-layouts.app>
