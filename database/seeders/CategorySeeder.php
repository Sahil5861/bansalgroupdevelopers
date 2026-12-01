<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Industrial Properties',
                'description' => 'Industrial plots, factories, warehouses and sheds.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Commercial Properties',
                'description' => 'Commercial spaces, offices and shops.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Investment Properties',
                'description' => 'Properties suitable for investment purposes.',
                'sort_order' => 3,
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'status' => true,
                    'sort_order' => $category['sort_order'],
                ]
            );
        }
    }
}