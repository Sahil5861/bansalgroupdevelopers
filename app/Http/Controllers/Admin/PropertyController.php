<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\City;
use App\Models\Feature;
use App\Models\Property;
use App\Models\Location;
use App\Models\PropertyLocationRelation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class PropertyController extends Controller
{
    public function index()
    {
        $categories = Category::where('status', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $state_ids = DB::table('states')->where('country_id', 101)->pluck('id')->toArray();
        $cities = City::whereIn('state_id', $state_ids)->get();

        $locations = Location::where('status', 1)->get();

        $features = Feature::where('status', 1)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $counts = [
            'all' => Property::count(),
            'available' => Property::where('availability_status', 'available')->count(),
            'reserved' => Property::where('availability_status', 'reserved')->count(),
            'sold' => Property::where('availability_status', 'sold')->count(),
            'rented' => Property::where('availability_status', 'rented')->count(),
        ];

        return view('admin.properties.index', compact(
            'categories',
            'cities',
            'counts',
            'features',
            'locations'
        ));
    }

    public function data(Request $request)
    {
        $query = Property::query()
            ->with([
                'propertyType.category',
                'getlocation'
            ])
            ->select('properties.*');

        // Filter by availability status
        if ($request->filled('tab_status')) {
            $query->where(
                'properties.availability_status',
                $request->tab_status
            );
        }


        if ($request->filled('category_id')) {
            $query->whereHas('propertyType', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        if ($request->filled('listing_type') && $request->listing_type != '') {
            $query->where(
                'properties.listing_type',
                $request->listing_type
            );
        }

        if ($request->filled('availability_status') && $request->availability_status != '') {
            $query->where(
                'properties.availability_status',
                $request->availability_status
            );
        }

        $counts = [
            'all' => Property::count(),
            'available' => Property::where('availability_status', 'available')->count(),
            'reserved' => Property::where('availability_status', 'reserved')->count(),
            'sold' => Property::where('availability_status', 'sold')->count(),
            'rented' => Property::where('availability_status', 'rented')->count(),
        ];

        return DataTables::eloquent($query)

            // Property title + code
            ->addColumn('property', function ($property) {

                return '
                    <div class="property-title-cell">
                        <div class="property-thumb">
                            <i class="bi bi-building"></i>
                        </div>

                        <div>
                            <strong>'.e($property->title).'</strong>
                            <small>'.e($property->property_code).'</small>
                        </div>
                    </div>
                ';
            })

            // Category
            ->addColumn('category', function ($property) {
                return $property->propertyType?->category?->name ?? '-';
            })

            // Category ID for filter
            ->addColumn('category_id', function ($property) {
                return $property->propertyType?->category_id;
            })
            ->addColumn('location', function ($property) {
                return $property->getLocation?->name;
            })

            // Property type
            ->addColumn('property_type', function ($property) {
                return $property->propertyType?->name ?? '-';
            })

            // Listing type
            ->editColumn('listing_type', function ($property) {

                $labels = [
                    'sale' => 'For sale',
                    'rent' => 'For rent',
                    'sale_and_rent' => 'Sale & rent',
                ];

                return '<span class="listing-badge">'
                    .e($labels[$property->listing_type] ?? $property->listing_type)
                    .'</span>';
            })

            // Area
            ->editColumn('area_size', function ($property) {

                if (! $property->area_size) {
                    return '-';
                }

                $units = [
                    'sq_ft' => 'Sq. Ft.',
                    'sq_yd' => 'Sq. Yd.',
                    'sq_m' => 'Sq. M.',
                    'acre' => 'Acre',
                    'hectare' => 'Hectare',
                ];

                return e($property->area_size.' '.
                    ($units[$property->area_unit] ?? $property->area_unit));
            })

            // Price
            ->editColumn('price', function ($property) {

                if ($property->price === null) {
                    return '-';
                }

                return '₹ '.number_format((float) $property->price, 0);
            })

            // Availability
            ->editColumn('availability_status', function ($property) {

                $labels = [
                    'available' => 'Available',
                    'reserved' => 'Reserved',
                    'sold' => 'Sold',
                    'rented' => 'Rented',
                ];

                $status = $property->availability_status;

                return '
                    <span class="status-badge status-'.e($status).'">
                        <span class="status-dot"></span>
                        '.e($labels[$status] ?? $status).'
                    </span>
                ';
            })

            // Active / inactive
            ->editColumn('status', function ($property) {

                if ($property->status) {
                    return '<span class="status-badge status-active">Active</span>';
                }

                return '<span class="status-badge status-inactive">Inactive</span>';
            })

            // Actions
            ->addColumn('actions', function ($property) {

                return '
                    <div class="property-actions">

                        <button  href="#" type="button"
                            class="property-action" onclick="openEditModal('.$property->id.')"
                            title="Edit property"
                            data-id="'.$property->id.'">
                            <i class="bi bi-pencil"></i>
                        </button>


                        <button type="button"
                            class="property-action" onclick="deleteItem(\''.$property->id.'\')"
                            title="View property"
                            data-view-id="'.$property->id.'">
                            <i class="bi bi-trash"></i>   
                        </button>

                    </div>
                ';
            })

            // Search category through relationship
            ->filterColumn('category', function ($query, $keyword) {

                $query->whereHas('propertyType.category', function ($q) use ($keyword) {
                    $q->where('categories.name', 'like', "%{$keyword}%");
                });
            })

            // Search property type through relationship
            ->filterColumn('property_type', function ($query, $keyword) {

                $query->whereHas('propertyType', function ($q) use ($keyword) {
                    $q->where('property_types.name', 'like', "%{$keyword}%");
                });
            })

            // Sort property title
            ->orderColumn('property', function ($query, $order) {
                $query->orderBy('properties.title', $order);
            })

            ->rawColumns([
                'property',
                'listing_type',
                'availability_status',
                'status',
                'actions',
            ])

            ->with([
                'counts' => $counts,
                'totalProperties' => $counts['all'],
            ])
            ->toJson();
    }

    public function types(Category $category)
    {
        $types = $category->propertyTypes()
            ->where('status', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($types);
    }

    public function edit($id)
    {
        $property = Property::with([
            'propertyType.category',
            'images',
            'getlocation',
            'features',
        ])->findOrFail($id);

        return response()->json([
            'status' => true,

            'data' => [
                ...$property->toArray(),

                'category_id' => $property->propertyType?->category_id,
                'property_location' => $property->getlocation?->id,

                'feature_image_url' => $property->feature_image
                    ? asset('storage/'.$property->feature_image)
                    : null,

                'images' => $property->images->map(function ($image) {
                    return [
                        'id' => $image->id,
                        'image' => $image->image,
                        'url' => asset('storage/'.$image->image_path),
                    ];
                })->values(),

                // Selected feature IDs
                'feature_ids' => $property->features->pluck('id')->values(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([

            'id' => [
                'nullable',
                'integer',
                'exists:properties,id',
            ],

            'property_type_id' => [
                'required',
                'exists:property_types,id',
            ],

            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'listing_type' => [
                'required',
                Rule::in(['sale', 'rent', 'sale_and_rent', 'purchase']),
            ],

            'ownership_type' => [
                'nullable',
                Rule::in(['freehold', 'leasehold']),
            ],

            'area_size' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'area_unit' => [
                'required',
                Rule::in(['sq_ft', 'sq_yd', 'sq_m', 'acre', 'hectare']),
            ],

            'price' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'location' => [
                'nullable',
            ],

            'price_unit' => [
                'nullable',
                Rule::in(['INR']),
            ],

            'negotiable' => [
                'nullable',
                'boolean',
            ],

            'possession_status' => [
                'nullable',
                Rule::in(['ready_to_move', 'under_construction']),
            ],

            'availability_status' => [
                'required',
                Rule::in(['available', 'reserved', 'sold', 'rented']),
            ],

            'featured' => [
                'nullable',
                'boolean',
            ],

            // Property Features
            'features' => [
                'nullable',
                'array',
            ],

            'features.*' => [
                'integer',
                Rule::exists('features', 'id')->where('status', 1),
            ],

            // Images
            'feature_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp,avif',
                'max:2048',
            ],

            'additional_images' => [
                'nullable',
                'array',
            ],

            'additional_images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp,avif',
                'max:2048',
            ],

        ]);

        $isEditing = ! empty($validated['id']);

        $property = $isEditing
            ? Property::findOrFail($validated['id'])
            : new Property;

        // Generate unique slug
        $originalSlug = Str::slug($validated['title']);
        $slug = $originalSlug;
        $counter = 1;

        while (
            Property::where('slug', $slug)
                ->when($isEditing, function ($query) use ($property) {
                    $query->where('id', '!=', $property->id);
                })
                ->exists()
        ) {
            $slug = $originalSlug.'-'.$counter++;
        }

        $property = DB::transaction(function () use (
            $request,
            $validated,
            $property,
            $isEditing,
            $slug
        ) {

            $payload = collect($validated)
                ->except([
                    'id',
                    'features',
                    'feature_image',
                    'additional_images',
                ])
                ->toArray();

            $payload['price_unit'] = 'INR';
            $payload['slug'] = $slug;
            $payload['negotiable'] = $request->boolean('negotiable');
            $payload['featured'] = $request->boolean('featured');
            $payload['status'] = true;

            if (! $isEditing) {
                $payload['property_code'] = $this->generatePropertyCode();
            }

            // Create or update property
            if ($isEditing) {
                $property->update($payload);
            } else {
                $property = Property::create($payload);
            }
            
            // Save Property Location
            $locationId = $request->input('property_location');
            
            if ($locationId) {
                PropertyLocationRelation::updateOrCreate(
                    [
                        'property_id' => $property->id,
                    ],
                    [
                        'location_id' => $locationId,
                    ]
                );
            } else {
                PropertyLocationRelation::where('property_id', $property->id)->delete();
            }

            // Sync property features
            $property->features()->sync($validated['features'] ?? []);

            // Upload featured image
            if ($request->hasFile('feature_image')) {

                if ($property->feature_image) {
                    Storage::disk('public')->delete(
                        $property->feature_image
                    );
                }

                $path = Storage::disk('public')->putFile(
                    'properties/featured',
                    $request->file('feature_image')
                );

                $property->update([
                    'feature_image' => $path,
                ]);
            }

            // Upload additional images
            if ($request->hasFile('additional_images')) {

                // Delete old gallery images during replacement
                foreach ($property->images as $image) {
                    Storage::disk('public')->delete($image->image_path);
                }

                $property->images()->delete();

                foreach ($request->file('additional_images') as $index => $file) {

                    $path = Storage::disk('public')->putFile(
                        'properties/gallery',
                        $file
                    );

                    $property->images()->create([
                        'image_path' => $path,
                        'sort_order' => $index,
                        'alt_text' => $property->title.'-additional-image-'.($index + 1),
                        'is_primary' => $index === 0,
                    ]);
                }
            }

            return $property;
        });

        return response()->json([
            'success' => true,
            'message' => $isEditing
                ? 'Property updated successfully.'
                : 'Property created successfully.',
            'property' => $property->load([
                'images',
                'features',
            ]),
        ]);
    }

    private function generatePropertyCode(): string
    {
        do {
            $code = 'BD-PROP-'.strtoupper(Str::random(6));
        } while (Property::where('property_code', $code)->exists());

        return $code;
    }

    public function destroy(Request $request)
    {
        $validated = $request->validate([
            'id' => [
                'required',
                'integer',
                'exists:properties,id',
            ],
        ]);

        $property = Property::withTrashed()
            ->with(['images'])
            ->findOrFail($validated['id']);

        // Collect image paths
        $imagePaths = [];

        // Featured image
        if ($property->feature_image) {
            $imagePaths[] = $property->feature_image;
        }

        // Gallery images
        foreach ($property->images as $image) {
            if ($image->image_path) {
                $imagePaths[] = $image->image_path;
            }
        }

        DB::transaction(function () use ($property) {

            // Remove feature associations
            $property->features()->detach();

            // Delete gallery records
            $property->images()->delete();

            // Permanently delete property
            $property->forceDelete();
        });

        // Delete physical images
        foreach ($imagePaths as $path) {
            Storage::disk('public')->delete($path);
        }

        return response()->json([
            'success' => true,
            'message' => 'Property and all related data deleted successfully.',
        ]);
    }
}
