@php
    $locale = app()->getLocale();
@endphp

<x-layouts.app :title="__('pages.gallery.title')" :description="__('pages.gallery.lead')">
    <x-page-hero :title="__('pages.gallery.title')" :lead="__('pages.gallery.lead')" />

    <section class="section" x-data="{ filter: 'all' }">
        <div class="container-x">
            <div class="no-scrollbar flex flex-wrap gap-2" role="group" aria-label="{{ __('ui.misc.category') }}">
                <button
                    type="button"
                    @click="filter = 'all'"
                    :aria-pressed="filter === 'all'"
                    class="rounded-full border px-4 py-2 text-sm transition"
                    :class="filter === 'all' ? 'border-primary-600 bg-primary-600 text-white' : 'border-line bg-white text-ink-soft hover:border-primary-300'"
                >
                    {{ __('pages.gallery.filter_all') }}
                </button>

                @foreach ($categories as $key => $category)
                    <button
                        type="button"
                        @click="filter = '{{ $key }}'"
                        :aria-pressed="filter === '{{ $key }}'"
                        class="rounded-full border px-4 py-2 text-sm transition"
                        :class="filter === '{{ $key }}' ? 'border-primary-600 bg-primary-600 text-white' : 'border-line bg-white text-ink-soft hover:border-primary-300'"
                    >
                        {{ $category[$locale] }}
                    </button>
                @endforeach
            </div>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($items as $item)
                    <figure x-show="filter === 'all' || filter === '{{ $item->category }}'" class="card overflow-hidden">
                        <x-media
                            :src="$item->image"
                            :alt="$item->getTranslation('alt', $locale)"
                            ratio="4 / 3"
                        />
                        <figcaption class="p-5">
                            <p class="text-xs font-semibold uppercase tracking-wider text-primary-600">
                                {{ $categories[$item->category][$locale] ?? $item->category }}
                            </p>
                            <p class="mt-2 text-sm font-medium text-ink">
                                {{ $item->getTranslation('title', $locale) }}
                            </p>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
