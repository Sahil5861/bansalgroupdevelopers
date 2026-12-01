<?php

namespace Database\Seeders;

use App\Models\Feature;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FeatureSeeder extends Seeder
{
    public function run(): void
    {
        $features = [
            'Electricity Connection',
            'Water Supply',
            'Road Access',
            'Parking Available',
            'Security',
            'Boundary Wall',
            'Fire Safety',
            'Power Backup',
            'Loading and Unloading Area',
            'Truck Access',
            'Main Road Connectivity',
            'Corner Property',
            'Wide Road',
            'Industrial Power Load',
            'Ready to Move',
            'Near Metro Station',
            'Near Highway',
            'Near Railway Station',
        ];

        foreach ($features as $index => $featureName) {

            Feature::updateOrCreate(
                [
                    'slug' => Str::slug($featureName),
                ],
                [
                    'name' => $featureName,
                    'icon' => null,
                    'status' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}