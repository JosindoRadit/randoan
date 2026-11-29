@php
    $locale = app()->getLocale();
    $name = $product->getTranslation('name', $locale);
    $tagline = $product->getTranslation('tagline', $locale);
    $description = $product->getTranslation('description', $locale);
@endphp

<x-layouts.app :title="$name" :description="$tagline">
    <x-page-hero
        :title="$name"
        :lead="$tagline"
        :crumbs="[__('ui.nav.products') => locale_route('products')]"
    />

    <section class="section">
        <div class="container-x grid gap-10 lg:grid-cols-[minmax(0,1fr)_22rem] lg:items-start">
            <div data-reveal>
                <x-media :src="$product->image" :alt="$name" ratio="16 / 10" class="rounded-[var(--radius-card)]" />

                <div class="prose-r mt-10 max-w-3xl">
                    {!! $description !!}
                </div>
            </div>

            <aside class="card h-fit p-6" aria-label="{{ __('pages.product.overview') }}">
                <h2 class="font-display text-base font-semibold text-ink">{{ __('pages.product.overview') }}</h2>

                @if ($product->category)
                    <p class="mt-4 text-xs font-semibold uppercase tracking-wider text-primary-600">{{ $product->category }}</p>
                @endif

                <a href="{{ wa_link(__('ui.misc.whatsapp_message', ['product' => $name])) }}" class="btn btn-wa mt-6 w-full" target="_blank" rel="noopener noreferrer">
                    <x-tf-icon name="tf-fab-whatsapp" class="size-5" />
                    {{ __('ui.cta.quote') }}
                </a>
            </aside>
        </div>
    </section>

    @if ($product->specs)
        <section class="section border-y border-line bg-paper">
            <div class="container-x">
                <x-section-head :title="__('pages.product.specs')" :lead="$tagline" />

                <div class="mt-10 grid gap-6 lg:grid-cols-2">
                    @foreach ($product->specs as $spec)
                        <div class="card overflow-hidden" data-reveal>
                            <table class="spec-table">
                                <caption class="px-4 pt-4">{{ $spec['group'][$locale] }}</caption>
                                <thead>
                                    <tr>
                                        <th scope="col">{{ __('pages.product.detail') }}</th>
                                        <th scope="col">{{ __('pages.product.value') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($spec['rows'] as $row)
                                        <tr>
                                            <td>{{ $row['label'][$locale] }}</td>
                                            <td data-label="{{ $row['label'][$locale] }}">{{ $row['value'][$locale] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section">
        <div class="container-x grid gap-10 lg:grid-cols-2">
            @if ($product->features)
                <div data-reveal>
                    <x-section-head :title="__('pages.product.features')" />
                    <ul class="mt-8 grid gap-3 sm:grid-cols-2">
                        @foreach ($product->features as $feature)
                            <li class="flex items-start gap-2.5 text-sm leading-relaxed text-ink-soft">
                                <x-heroicon-o-check class="mt-0.5 size-4 shrink-0 text-primary-600" aria-hidden="true" />
                                {{ $feature[$locale] }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($product->applications)
                <div data-reveal>
                    <x-section-head :title="__('pages.product.applications')" />
                    <ul class="mt-8 flex flex-wrap gap-2.5">
                        @foreach ($product->applications as $tag)
                            <li class="rounded-full border border-line bg-white px-4 py-2 text-sm text-ink-soft">
                                {{ config('randoan.application_tags.'.$tag.'.'.$locale) ?? $tag }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </section>

    @if ($product->gallery)
        <section class="section border-y border-line bg-paper">
            <div class="container-x">
                <x-section-head :title="__('pages.product.gallery')" />

                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($product->gallery as $image)
                        <div data-reveal>
                            <x-media :src="$image" :alt="$name" ratio="4 / 3" class="rounded-[var(--radius-card)]" />
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-cta-band
        :title="__('pages.product.quote_title', ['name' => $name])"
        :lead="__('pages.product.quote_body')"
        :message="__('ui.misc.whatsapp_message', ['product' => $name])"
    />

    @if ($articles->isNotEmpty())
        <section class="section border-t border-line">
            <div class="container-x">
                <x-section-head :title="__('ui.misc.related_articles')" />

                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    @foreach ($articles as $article)
                        <div data-reveal>
                            <x-article-card :article="$article" />
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($related->isNotEmpty())
        <section class="section border-t border-line bg-paper">
            <div class="container-x">
                <x-section-head :title="__('ui.misc.related_products')" />

                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    @foreach ($related as $item)
                        <div data-reveal>
                            <x-product-card :product="$item" />
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
