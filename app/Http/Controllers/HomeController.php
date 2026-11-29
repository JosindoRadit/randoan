<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\GalleryItem;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::published()->orderBy('sort_order')->get();
        $regions = config('randoan.client_regions');

        return view('pages.home', [
            'products' => $products,
            'articles' => Article::published()->latest('published_at')->take(3)->get(),
            'gallery' => GalleryItem::orderBy('sort_order')->take(8)->get(),
            'regions' => $regions,
            'stats' => [
                ['value' => 48, 'suffix' => '%', 'label' => __('ui.stats.local')],
                ['value' => count($regions), 'suffix' => '', 'label' => __('ui.stats.provinces')],
                ['value' => $products->count(), 'suffix' => '', 'label' => __('ui.stats.products')],
                ['value' => count(config('randoan.packages')), 'suffix' => '', 'label' => __('ui.stats.packages')],
            ],
        ]);
    }
}
