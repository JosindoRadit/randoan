<x-layouts.app :title="__('pages.products.title')" :description="__('pages.products.lead')">
    <x-page-hero :title="__('pages.products.title')" :lead="__('pages.products.lead')" />

    <section class="section">
        <div class="container-x">
            @if ($products->isEmpty())
                <x-confirm-flag>{{ __('pages.products.empty') }}</x-confirm-flag>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($products as $product)
                        <div data-reveal>
                            <x-product-card :product="$product" />
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <x-cta-band :title="__('pages.home.cta.title')" :lead="__('pages.home.cta.lead')" />
</x-layouts.app>
