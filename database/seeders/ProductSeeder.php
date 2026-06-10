<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        if (Product::query()->exists()) {
            return;
        }

        Category::query()
            ->orderBy('id')
            ->each(function (Category $category): void {
                Product::factory()
                    ->count(8)
                    ->for($category)
                    ->create();
            });
    }
}
