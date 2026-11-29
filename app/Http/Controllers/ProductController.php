<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        return view('pages.products', [
            'products' => Product::published()->orderBy('sort_order')->get(),
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_published, 404);

        return view('pages.product', [
            'product' => $product,
            'related' => Product::published()
                ->whereKeyNot($product->getKey())
                ->orderBy('sort_order')
                ->take(3)
                ->get(),
            'articles' => Article::published()
                ->where('product_id', $product->id)
                ->latest('published_at')
                ->take(3)
                ->get(),
        ]);
    }
}
