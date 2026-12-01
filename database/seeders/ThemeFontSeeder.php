<?php

namespace Database\Seeders;

use App\Models\ThemeFont;
use Illuminate\Database\Seeder;

class ThemeFontSeeder extends Seeder
{
    public function run(): void
    {
        $fonts = config('frontend_themes.fonts', []);

        foreach ($fonts as $key => $font) {

            ThemeFont::updateOrCreate(
                ['key' => $key],
                [
                    'name'         => $font['name'],
                    'pair'         => $font['pair'] ?? null,
                    'display'      => $font['display'],
                    'body'          => $font['body'],
                    'logo'           => $font['logo'] ?? null,
                    'google_query'   => $font['google_query'] ?? null,
                    'is_active'      => true,
                    'sort_order'     => array_search(
                        $key,
                        array_keys($fonts)
                    ) + 1,
                    'created_by'     => null,
                ]
            );
        }
    }
}
