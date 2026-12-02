<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Location;
use App\Models\Category;
use App\Models\Feature;

use Illuminate\Support\Facades\Storage;

use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

use Yajra\DataTables\Facades\DataTables;
class LocationController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('status', 1)->get();
        $features = Feature::where('status', 1)->orderBy('name')->get();

        if ($request->ajax()) {

            $query = Location::with('category');

            return DataTables::eloquent($query)

                ->addColumn('name', function ($row) {
                    return '<span>'.$row->name.'</span> </br> <small>'.$row->slug.'</small>';
                })

                ->addColumn('category', function ($row) {
                    return $row->category?->name ?? '-';
                })

                ->addColumn('action', function ($row) {
                    return '
                        <div class="property-actions">
                            <button type="button"
                                class="property-action"
                                onclick="openEditModal('.$row->id.')"
                                title="Edit location">
                                <i class="bi bi-pencil"></i>
                            </button>

                            <button type="button"
                                class="property-action"
                                onclick="deleteItem(\''.$row->id.'\')"
                                title="Delete location">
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

                ->rawColumns(['category', 'status', 'action', 'name'])
                ->toJson();
        }

        return view('admin.location.index', compact('categories', 'features'));
    }


    public function edit(Request $request, $id){
        $loc = Location::where('id', $id)->first();

        if ($loc) {

            $features = $loc->features->map(function ($feature){
                return [
                    'id' => $feature->id,
                    'name' => $feature->namme,
                    'value' => $feature->pivot['value'],
                ];
            })->values();

            $payload = [
                'id' => $loc->id,
                'name' => $loc->name,
                'slug' => $loc->slug,
                'category_id' => $loc->category_id,
                'features'  => $features,
                'short_desc' => $loc->short_desc,
                'description' => $loc->description,
                'status' => $loc->status,
                'listing_for' => $loc->listing_for,
                'meta_content' => $loc->meta_content,
                'location_image' => asset('storage'.'/'.$loc->location_image),
            ];
            return response()->json([
                'status' => true,
                'data' => $payload
            ], 200);
        }
        else{
            return response()->json([
                'status' => false,
                'message' => 'Data not found'
            ], 400);
        }
    }


    protected function generateSlug($title)
    {
        return Str::slug($title);
    }
    


    public function store(Request $request){
        $request->validate([
            'title' => 'required',
            'category_id' => 'required',
            'short_desc' => 'required',
            'description' => 'nullable',
            'status' => 'nullable',
            'listing_for.*' => 'required|in:sale,purchase,rent',

            'features' => 'nullable|array',
            'features.*.feature_id' => 'required|exists:features,id|distinct',
            'features.*.value' => 'required|string|max:255',
        ]);


        $slug = $request->slug ?? $this->generateSlug($request->title);

        $is_update = !empty($request->id);
        $loc = $is_update ? Location::where('id', $request->id)->first() : new Location();

        $loc->name = $request->title;
        $loc->slug = $slug;
        $loc->listing_for = $request->listing_for;
        $loc->category_id = $request->category_id;
        $loc->short_desc = $request->short_desc;
        $loc->description = $request->description;
        $loc->meta_content = $request->meta_content;
        $loc->status = $request->status;

        
        if ($request->hasFile('locationImage')) {

            if ($loc->location_image) {
                Storage::disk('public')->delete(
                    $loc->location_image
                );
            }

            $path = Storage::disk('public')->putFile(
                'location/images',
                $request->file('locationImage')
            );

            $loc->location_image = $path;
        }

        if ($loc->save()) {

            $syncData = [];

            foreach ($request->input('features', []) as $item) {
                $syncData[$item['feature_id']] = [
                    'value' => $item['value']
                ];
            }

            // Save or update location features
            $loc->features()->sync($syncData);


            return response()->json([
                'status' => true,
                'message' => $is_update ? 'Location Updated Successfully !' : 'Location Added Successfully !',
            ]);
        }
        else{
            return response()->json([
                'status' => true,
                'message' => 'Something went wrong !',
            ]);         
        }
    }
}
