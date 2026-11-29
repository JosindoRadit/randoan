<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all()->keyBy(fn (Product $p) => $p->getTranslation('slug', 'id'));

        foreach (require database_path('seeders/data/articles.php') as $data) {
            $related = $data['related_product'] ?? null;

            $attributes = [
                'slug' => $data['slug'],
                'title' => $data['title'],
                'excerpt' => $data['excerpt'],
                'body' => $data['body'],
                'category' => $data['category'],
                'tags' => $data['tags'],
                'meta_title' => $data['meta_title'],
                'meta_description' => $data['meta_description'],
                'image' => '/images/articles/'.$data['slug']['id'].'.jpg',
                'product_id' => $related ? $products->get($related)?->id : null,
                'published_at' => $data['published_at'],
                'is_published' => $data['is_published'],
            ];

            $article = Article::query()->where('slug->id', $data['slug']['id'])->first();

            $article ? $article->update($attributes) : Article::create($attributes);
        }
    }
}
