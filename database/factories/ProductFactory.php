<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    private const ICONS = [
        'chart-bar',
        'cloud',
        'code-bracket',
        'command-line',
        'inbox',
        'rectangle-stack',
        'shield-check',
        'sparkles',
        'user-group',
    ];

    private const ACCENTS = [
        'from-violet-500 to-indigo-600',
        'from-sky-500 to-cyan-500',
        'from-orange-500 to-rose-500',
        'from-fuchsia-500 to-pink-500',
        'from-emerald-500 to-teal-600',
        'from-blue-500 to-indigo-600',
        'from-amber-500 to-orange-600',
        'from-purple-500 to-violet-600',
    ];

    public function definition(): array
    {
        $name = Str::title(fake()->unique()->words(fake()->numberBetween(2, 3), true));

        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('####'),
            'description' => fake()->sentence(fake()->numberBetween(10, 16)),
            'price' => fake()->randomFloat(2, 9, 199),
            'icon' => fake()->randomElement(self::ICONS),
            'accent' => fake()->randomElement(self::ACCENTS),
            'featured' => fake()->boolean(25),
        ];
    }
}
