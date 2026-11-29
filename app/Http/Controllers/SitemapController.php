<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Product;

class SitemapController extends Controller
{
    public function __invoke()
    {
        $pages = [
            'home', 'history', 'vision', 'structure', 'products',
            'services', 'gallery', 'articles', 'clients', 'contact',
        ];

        $urls = [];

        foreach (config('randoan.locales') as $locale) {
            foreach ($pages as $page) {
                $urls[] = [
                    'loc' => route($locale.'.'.$page),
                    'priority' => $page === 'home' ? '1.0' : '0.7',
                ];
            }

            foreach (Product::published()->get() as $product) {
                $urls[] = [
                    'loc' => route($locale.'.product', $product),
                    'priority' => '0.8',
                ];
            }

            foreach (Article::published()->get() as $article) {
                $urls[] = [
                    'loc' => route($locale.'.article', $article),
                    'lastmod' => $article->published_at?->toAtomString(),
                    'priority' => '0.6',
                ];
            }
        }

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
