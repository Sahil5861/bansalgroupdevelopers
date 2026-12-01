<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::first();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'settings.site_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'settings.site_footer_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'settings.site_favicon' => 'nullable|file|mimes:ico,png,jpg,webp|max:2048',
        ]);

        $settings = Setting::firstOrNew();

        $fields = [
            'site_name',
            'site_tagline',
            'site_url',
            'contact_email',
            'contact_alt_email',
            'contact_phone',
            'contact_alt_phone',
            'whatsapp_number',
            'working_hours',
            'office_address',
            'google_map_url',
            'facebook_url',
            'instagram_url',
            'linkedin_url',
            'youtube_url',
            'twitter_url',
            'footer_description',
            'footer_copyright',
            'footer_bottom_text',
        ];

        foreach ($fields as $field) {
            $settings->$field = $request->input("settings.$field");
        }

        // File uploads
        $fileFields = [
            'site_logo',
            'site_footer_logo',
            'site_favicon',
        ];

        foreach ($fileFields as $field) {

            if ($request->hasFile("settings.$field")) {

                if ($settings->$field) {
                    Storage::disk('public')->delete($settings->$field);
                }

                $settings->$field = $request->file("settings.$field")
                    ->store('settings', 'public');
            }
        }

        $settings->save();

        return back()->with('success', 'Settings updated successfully.');
    }
}
