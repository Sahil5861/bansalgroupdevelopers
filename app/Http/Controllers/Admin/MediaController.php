<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Models\MediaFolder;
use App\Models\MediaFile;

class MediaController extends Controller
{
    // Media Manager Listing
    
    public function index(Request $request)
    {
        $userId = auth()->id();
        $folderId = $request->folder_id;

        $currentFolder = null;

        if ($folderId) {
            $currentFolder = MediaFolder::where('user_id', $userId)
                ->findOrFail($folderId);
        }

        $folders = MediaFolder::where('user_id', $userId)
            ->where('parent_id', $folderId)
            ->orderBy('name')
            ->get();

        $files = MediaFile::where('user_id', $userId)
            ->where('folder_id', $folderId)
            ->latest()
            ->paginate(20);

        if ($request->ajax()) {
            return response()->json([
                'html' => view('admin.media.partials.file-card', [
                    'files' => $files
                ])->render(),
                'next_page' => $files->hasMorePages()
                    ? $files->currentPage() + 1
                    : null
            ]);
        }

        // Breadcrumb
        $breadcrumbs = collect();
        $folder = $currentFolder;

        while ($folder) {
            $breadcrumbs->prepend($folder);
            $folder = $folder->parent;
        }

        $folderTree = MediaFolder::where('user_id', $userId)
        ->whereNull('parent_id')
        ->with('childrenRecursive')
        ->orderBy('name')
        ->get();

        return view('admin.media.index', compact(
            'folders',
            'files',
            'currentFolder',
            'folderTree',
            'breadcrumbs'
        ));
    }


    // Create Folder
    public function storeFolder(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|integer'
        ]);

        $userId = auth()->id();

        if ($request->parent_id) {
            MediaFolder::where('user_id', $userId)
                ->findOrFail($request->parent_id);
        }

        $folder = MediaFolder::create([
            'user_id' => $userId,
            'parent_id' => $request->parent_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return back()->with('success', 'Folder created successfully.');
    }

    // Rename Folder
    public function renameFolder(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $folder = MediaFolder::where('user_id', auth()->id())
            ->findOrFail($id);

        $folder->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return back()->with('success', 'Folder renamed successfully.');
    }

    // Upload Files
    public function upload(Request $request)
    {
        $request->validate([
            'folder_id' => 'nullable|integer',
            'files' => 'required|array',
            'files.*' => 'required|file|max:20480'
        ]);

        $userId = auth()->id();

        $folderId = $request->folder_id;

        if ($folderId) {
            MediaFolder::where('user_id', $userId)
                ->findOrFail($folderId);
        }

        foreach ($request->file('files') as $file) {

            $originalName = $file->getClientOriginalName();

            $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();

            $path = $file->storeAs(
                'media/' . $userId . '/' . date('Y/m'),
                $fileName,
                'public'
            );

            MediaFile::create([
                'user_id' => $userId,
                'folder_id' => $folderId,
                'name' => pathinfo($originalName, PATHINFO_FILENAME),
                'file_name' => $originalName,
                'file_path' => $path,
                'file_type' => $file->getMimeType(),
                'extension' => $file->getClientOriginalExtension(),
                'file_size' => $file->getSize()
            ]);
        }

        return back()->with('success', 'Files uploaded successfully.');
    }

    // Rename File
    public function renameFile(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $file = MediaFile::where('user_id', auth()->id())
            ->findOrFail($id);

        $file->update([
            'name' => $request->name
        ]);

        return back()->with('success', 'File renamed successfully.');
    }

    // Move File
    public function moveFile(Request $request, $id)
    {
        $request->validate([
            'folder_id' => 'nullable|integer'
        ]);

        $userId = auth()->id();

        $file = MediaFile::where('user_id', $userId)
            ->findOrFail($id);

        if ($request->folder_id) {
            MediaFolder::where('user_id', $userId)
                ->findOrFail($request->folder_id);
        }

        $file->update([
            'folder_id' => $request->folder_id
        ]);

        return back()->with('success', 'File moved successfully.');
    }

    // Delete File
    public function deleteFile($id)
    {
        $file = MediaFile::where('user_id', auth()->id())
            ->findOrFail($id);

        Storage::disk('public')->delete($file->file_path);

        $file->delete();

        return back()->with('success', 'File deleted successfully.');
    }

    // Delete Folder
    public function deleteFolder($id)
    {
        $folder = MediaFolder::where('user_id', auth()->id())
            ->findOrFail($id);

        $this->deleteFolderContents($folder);

        return back()->with('success', 'Folder deleted successfully.');
    }

    private function deleteFolderContents($folder)
    {
        foreach ($folder->children as $child) {
            $this->deleteFolderContents($child);
        }

        foreach ($folder->files as $file) {
            Storage::disk('public')->delete($file->file_path);
            $file->delete();
        }

        $folder->delete();
    }
}
