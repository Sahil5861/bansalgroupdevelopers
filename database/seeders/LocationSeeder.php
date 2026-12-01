<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [

            // Industrial Areas
            [
                'name' => 'Bawana',
                'category' => 'industrial',
            ],
            [
                'name' => 'IMT Kharkhoda',
                'category' => 'industrial',
            ],
            [
                'name' => 'Narela',
                'category' => 'industrial',
            ],
            [
                'name' => 'Mundka',
                'category' => 'industrial',
            ],

            // Commercial Areas
            [
                'name' => 'Delhi',
                'category' => 'commercial',
            ],
            [
                'name' => 'Gurugram',
                'category' => 'commercial',
            ],
            [
                'name' => 'Noida',
                'category' => 'commercial',
            ],
            [
                'name' => 'Faridabad',
                'category' => 'commercial',
            ],
        ];

        foreach ($locations as $location) {
            Location::updateOrCreate(
                [
                    'name' => $location['name'],
                    'category' => $location['category'],
                ],
                $location
            );
        }
    }
}