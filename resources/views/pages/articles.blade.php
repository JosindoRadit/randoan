<x-layouts.app :title="__('pages.articles.title')" :description="__('pages.articles.lead')">
    <x-page-hero :title="__('pages.articles.title')" :lead="__('pages.articles.lead')" />

    <section class="section">
        <div class="container-x">
            @if ($articles->isEmpty())
                <x-confirm-flag>{{ __('pages.articles.empty') }}</x-confirm-flag>
            @else
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($articles as $article)
                        <div data-reveal>
                            <x-article-card :article="$article" />
                        </div>
                    @endforeach
                </div>

                <div class="mt-12">{{ $articles->links() }}</div>
            @endif
        </div>
    </section>

    <x-cta-band :title="__('pages.home.cta.title')" :lead="__('pages.home.cta.lead')" />
</x-layouts.app>
