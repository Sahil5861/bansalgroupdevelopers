<?php

namespace Database\Seeders;

use App\Models\ThemePreset;
use Illuminate\Database\Seeder;

class ThemePresetSeeder extends Seeder
{
    public function run(): void
    {
        $presets = config('frontend_themes.presets', []);

        foreach ($presets as $key => $preset) {

            $colors = $preset;

            unset(
                $colors['name'],
                $colors['subtitle'],
                $colors['mode']
            );

            ThemePreset::updateOrCreate(
                ['key' => $key],
                [
                    'name'       => $preset['name'],
                    'subtitle'   => $preset['subtitle'] ?? null,
                    'mode'       => $preset['mode'] ?? 'light',
                    'colors'     => $colors,
                    'is_active'  => true,
                    'sort_order' => array_search(
                        $key,
                        array_keys($presets)
                    ) + 1,
                    'created_by' => null,
                ]
            );
        }
    }
}
