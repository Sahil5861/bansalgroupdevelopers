<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BannerImage;
use Illuminate\Support\Facades\DB;

class BannerImageController extends Controller
{
    public function index()
    {
        $slides = BannerImage::orderBy('order')->get();

        return view('admin.banner-images.index', compact('slides'));
    }

    public function store(Request $request)
    {

        // dd($request->all());exit;

        $validated = $request->validate([
            'slides' => 'nullable|array|min:1|max:5',

            'slides.*.id' => 'nullable|integer',
            'slides.*.slide_title' => 'nullable|string|max:255',
            'slides.*.slide_description' => 'nullable|string',
            'slides.*.slide_tagline' => 'nullable|string|max:255',
            'slides.*.slide_button_btn_text' => 'nullable|string|max:255',
            'slides.*.status' => 'required|boolean',
            'slides.*.slide_button_url' => 'nullable|url|max:2048',
            'slides.*.banner_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        // dd($request->all());exit;

        DB::transaction(function () use ($validated) {

            $savedIds = [];

            foreach ($validated['slides'] as $index => $slide) {

                $banner = !empty($slide['id'])
                    ? BannerImage::findOrNew($slide['id'])
                    : new BannerImage();

                $banner->slide_title = $slide['slide_title'] ?? '';
                $banner->slide_description = $slide['slide_description'] ?? null;
                $banner->slide_tagline = $slide['slide_tagline'] ?? null;
                $banner->slide_button_btn_text = $slide['slide_button_btn_text'] ?? null;
                $banner->order = $index + 1;
                $banner->status = $slide['status'];

                if (!empty($slide['banner_image'])) {

                    if ($banner->banner_image) {
                        \Storage::disk('public')->delete($banner->banner_image);
                    }
                
                    $banner->banner_image = $slide['banner_image']
                        ->store('banner-images', 'public');
                }
                
                $banner->slide_button_url = $slide['slide_button_url'] ?? null;

                $banner->save();

                $savedIds[] = $banner->id;
            }

            // Remove sliders deleted from the form
            BannerImage::whereNotIn('id', $savedIds)->delete();
        });

        return redirect()
            ->route('admin.banner-images.index')
            ->with('success', 'Banner sliders updated successfully.');
    }
}