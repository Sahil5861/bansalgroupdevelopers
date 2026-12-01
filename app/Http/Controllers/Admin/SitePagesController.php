<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\SitePage;

use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class SitePagesController extends Controller
{
    public function index(Request $request){
        if ($request->ajax()) {
            $query = SitePage::query();

            return DataTables::eloquent($query)

            ->editColumn('title', function($row){
                return '<span>'.$row->title.'</span> </br> <small>'.$row->slug.'</small>';
            })

            ->editColumn('short_desc', function ($row) {
                return Str::limit($row->short_desc, 50, '...');
            })

            ->addColumn('action', function ($row) {
                return '
                    <div class="property-actions">
                        <button type="button"
                            class="property-action"
                            onclick="openEditModal('.$row->id.')"
                            title="Edit Page">
                            <i class="bi bi-pencil"></i>
                        </button>

                        <button type="button"
                            class="property-action"
                            onclick="deleteItem(\''.$row->id.'\')"
                            title="Delete Page">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                ';
            })

            ->addColumn('status', function ($row) {
                return $row->status
                    ? '<span class="status-badge status-active">Active</span>'
                    : '<span class="status-badge status-inactive">Inactive</span>';
            })

            ->rawColumns(['status', 'action', 'title', 'short_desc'])

            ->toJson();
        }

        return view('admin.pages.index');
    }


    protected function generateSlug($title)
    {
        return Str::slug($title);
    }


    public function edit(Request $request, $id){
        $site_page = SitePage::where('id', $id)->first();

        if ($site_page) {
            return response()->json([
                'status' => true,
                'data' => $site_page
            ]);
        }
        else{
            return response()->json([
                'status' => false,
                'message' => 'somethin went wrong',
            ]);
        }
    }


    public function store(Request $request){
        $request->validate([
            'title' => 'required|max:255|string',
            'slug' => 'nullable',
            'status' => 'required',
            'short_desc' => 'nullable',
            'page_content' => 'required',
            'meta_content' => 'nullable'
        ]);


        

        $page = !empty($request->id) ? SitePage::where('id', $request->id)->first() : new SitePage();

        $page->title = $request->title;
        $page->slug = $request->slug ?? $this->generateSlug($request->title);
        $page->status = $request->status;
        $page->short_desc = $request->short_desc;
        $page->meta_content = $request->meta_content;
        $page->page_content = $request->page_content;

        if ($page->save()) {
            return response()->json([
                'status' => true,
                'message' => !empty($request->id) ? 'Page updated Successfully !' : 'Page created Successfully !',
            ], 200);
        }
        else{
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
            ], 500);
        }
    }


    public function destroy(Request $request){
        $request->validate([
            'id' => 'required'
        ]);

        $page = SitePage::where('id', $request->id)->first();

        if ($page) {
            $page->delete();


            return response()->json([
                'status' => true,
                'mesage' => 'Page Deleted Successfully !',
            ]);
        }
        else{
            return response()->json([
                'status' => false,
                'message' => 'Page not found'
            ]);
        }
    }
}
