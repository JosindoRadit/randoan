<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        foreach (require database_path('seeders/data/products.php') as $data) {
            $product = Product::query()->where('slug->id', $data['slug']['id'])->first();

            $product ? $product->update($data) : Product::create($data);
        }
    }
}
