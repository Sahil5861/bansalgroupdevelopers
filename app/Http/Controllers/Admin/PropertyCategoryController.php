<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class PropertyCategoryController extends Controller
{
    public function index(Request $request){
        if ($request->ajax()) {
            $query = Category::query();

            return DataTables::eloquent($query)
            ->addColumn('category', function($row){
                return '<div class="property-title-cell">
                            <div class="property-thumb">
                                <i class="bi bi-building"></i>
                            </div>

                            <div>
                                <strong>'.e($row->title).'</strong>
                                <small>'.e($row->slug).'</small>
                            </div>
                        </div>';
            })

            ->editColumn('status', function ($row) {

                if ($row->status) {
                    return '<span class="status-badge status-active">Active</span>';
                }

                return '<span class="status-badge status-inactive">Inactive</span>';
            })

            ->addColumn('actions', function ($property) {

                $deleteId = base64_encode($property->id);

                return '
                    <div class="property-actions">

                        <button  href="#" type="button"
                            class="property-action" onclick="openEditModal('.$property->id.')"
                            title="Edit property"
                            data-id="'.$property->id.'">
                            <i class="bi bi-pencil"></i>
                        </button>


                        <button type="button"
                            class="property-action" onclick="deleteItem(\''.$deleteId.'\')"
                            title="View property"
                            data-view-id="'.base64_encode($property->id).'">
                            <i class="bi bi-trash"></i>   
                        </button>

                    </div>
                ';
            })

            ->rawColumns([
                'category',
                'status',
                'actions',
            ])

            ->toJson();
        }
        return view('admin.categories.index');
    }


    public function store(Request $request){
        $request->validate([
            'title' => 'required',
            'description' => 'nullable'
        ]);


        $category = !empty($request->id) ? Category::findOrFail($request->id) : new Category();

        $category->name = $request->title;
        $category->slug = $request->title;
        $category->description = $request->description;
        $category->status = $request->status;


        if ($category->save()) {
            $json = [
                'status' => true,
                'message' => !empty($request->id) ? 'Category updated successfuly !' : 'Category Added Successfully !',
            ]; 
        }
        else{
            $json = [
                'status' => true,
                'message' => 'Something went wrong',
            ];
        }

        return response()->json($json);
    }

    public function edit($id){
        $category = Category::findOrFail($id);

        if ($category) {
            $json = [
                'status' => true,
                'data' => $category
            ];
        }
        else{
            $json = [
                'status' => false,
                'message' => 'No Category found'
            ];
        }

        return response()->json($json);
    }

    public function destroy(Request $request){
        $id = base64_decode($request->id);

        $category = Category::findOrFail($id);


        if ($category) {
            $category->delete();

            $json = [
                'status' => true,
                'message' => 'Category deleted successfully !'
            ];
        }
        else{
            $json = [
                'status' => false,
                'message' => 'Something went wrong !'
            ]; 
        }
    }
}
