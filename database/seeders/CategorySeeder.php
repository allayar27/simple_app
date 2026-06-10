<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Analytics', 'slug' => 'analytics', 'description' => 'Reporting, metrics, and product intelligence tools.'],
            ['name' => 'Design', 'slug' => 'design', 'description' => 'Creative tools for modern product and brand teams.'],
            ['name' => 'Developer Tools', 'slug' => 'developer-tools', 'description' => 'Infrastructure and workflows for software teams.'],
            ['name' => 'Productivity', 'slug' => 'productivity', 'description' => 'Focused tools that help teams get more done.'],
            ['name' => 'Security', 'slug' => 'security', 'description' => 'Products that protect data, access, and infrastructure.'],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                $category,
            );
        }
    }
}
