<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\PropertyType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PropertyTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            'Industrial Properties' => [
                'Industrial Plot',
                'Factory',
                'Industrial Shed',
                'Warehouse',
                'Industrial Building',
            ],

            'Commercial Properties' => [
                'Commercial Shop',
                'Office Space',
                'Commercial Building',
                'Showroom',
            ],

            'Investment Properties' => [
                'Industrial Investment Property',
                'Commercial Investment Property',
                'Land Investment',
            ],
        ];

        foreach ($types as $categoryName => $propertyTypes) {

            $category = Category::where('name', $categoryName)->first();

            if (!$category) {
                continue;
            }

            foreach ($propertyTypes as $index => $typeName) {

                PropertyType::updateOrCreate(
                    [
                        'category_id' => $category->id,
                        'slug' => Str::slug($typeName),
                    ],
                    [
                        'name' => $typeName,
                        'description' => null,
                        'status' => true,
                        'sort_order' => $index + 1,
                    ]
                );
            }
        }
    }
}