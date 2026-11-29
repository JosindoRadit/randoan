<x-layouts.app :title="__('pages.structure.title')" :description="__('pages.structure.lead')">
    <x-page-hero :title="__('pages.structure.title')" :lead="__('pages.structure.lead')" :crumbs="[__('ui.nav.about') => null]" />

    <section class="section">
        <div class="container-x">
            <x-confirm-flag>{{ __('pages.structure.note') }}</x-confirm-flag>

            <x-media
                src="/images/structure.jpg"
                :alt="__('pages.structure.image_alt')"
                ratio="16 / 9"
                class="mt-8 rounded-[var(--radius-card)]"
            />
        </div>
    </section>
</x-layouts.app>
