<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ThemeController extends Controller
{
    public function update(Request $request): JsonResponse
    {
        // $fontKeys = array_keys(config('frontend_themes.fonts', []));
        // $presetKeys = array_merge(array_keys(config('frontend_themes.presets', [])), ['custom']);

        $validated = $request->validate([
            'theme_id'    => 'required',
            'theme_preset' => ['required', 'string'],
            'theme_primary' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'theme_accent' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'theme_background' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'theme_text' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'theme_font' => ['required', 'string'],
            'theme_layout' => ['required', Rule::in(['boxed', 'full'])],
            'theme_mode' => ['required', Rule::in(['light', 'dark'])],
        ]);

        $settings = Setting::first();
        if (! $settings) {
            $settings = Setting::create($validated);
        } else {
            $settings->update($validated);
        }

        return response()->json([
            'status' => true,
            'message' => 'Theme saved to database and applied to all customer pages.',
            'theme' => [
                'preset' => $settings->theme_preset,
                'primary' => $settings->theme_primary,
                'accent' => $settings->theme_accent,
                'background' => $settings->theme_background,
                'text' => $settings->theme_text,
                'font' => $settings->theme_font,
                'layout' => $settings->theme_layout,
                'mode' => $settings->theme_mode,
            ],
        ]);
    }
}