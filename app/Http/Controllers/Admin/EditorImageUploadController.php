<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * Reusable image upload endpoint for the rich text editor.
 * The target folder comes from config('editor.profiles') — never from raw user input.
 */
class EditorImageUploadController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $profiles = config('editor.profiles', []);

        $validated = $request->validate([
            'image'     => [
                'required',
                'file',
                'mimes:' . implode(',', config('editor.mimes', ['jpg', 'jpeg', 'png', 'webp', 'avif'])),
                'max:' . (int) config('editor.max_size_kb', 5120),
            ],
            'directory' => ['nullable', 'string', Rule::in(array_keys($profiles))],
        ], [
            'image.mimes' => 'Only JPG, JPEG, PNG, WEBP and AVIF images are allowed.',
            'image.max'   => 'The image may not be larger than ' . round(config('editor.max_size_kb', 5120) / 1024, 1) . ' MB.',
            'directory.in' => 'Unknown upload directory.',
        ]);

        $profile = $profiles[$validated['directory'] ?? 'default'] ?? $profiles['default'];
        $disk    = config('editor.disk', 'public');
        $folder  = trim($profile['directory'], '/') . '/' . now()->format('Y/m');

        // hashName() => random, extension taken from the real MIME type (not the client filename)
        $path = $request->file('image')->store($folder, ['disk' => $disk, 'visibility' => 'public']);

        if (! $path) {
            return response()->json(['success' => false, 'message' => 'The image could not be saved.'], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Image uploaded.',
            'url' => parse_url(Storage::disk($disk)->url($path), PHP_URL_PATH), // returns /storage/...
            'path'    => $path,
        ], 201);
    }
}
