<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            CategorySeeder::class,
            PropertyTypeSeeder::class,
            FeatureSeeder::class,
            LocationSeeder::class,
            ThemePresetSeeder::class,
            ThemeFontSeeder::class,
        ]);
    }
}