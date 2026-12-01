<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class TestimonialController extends Controller
{
    /**
     * Display FAQs listing.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $query = Testimonial::query();

            return DataTables::eloquent($query)

                ->editColumn('title', function ($row) {
                    return '<span>' . e($row->title) . '</span>';
                })

                ->editColumn('author', function ($row) {
                    return '<span>' . e($row->author) . '</span>';
                })

                ->editColumn('short_desc', function ($row) {
                    return '<span>' . e(
                        Str::limit(strip_tags($row->short_desc), 80)
                    ) . '</span>';
                })

                ->addColumn('status', function ($row) {
                    return $row->status
                        ? '<span class="status-badge status-active">Active</span>'
                        : '<span class="status-badge status-inactive">Inactive</span>';
                })

                ->addColumn('action', function ($row) {
                    return '
                        <div class="property-actions">

                            <button type="button"
                                class="property-action"
                                onclick="openEditModal(' . $row->id . ')"
                                title="Edit FAQ">
                                <i class="bi bi-pencil"></i>
                            </button>

                            <button type="button"
                                class="property-action"
                                onclick="deleteItem(\'' . $row->id . '\')"
                                title="Delete FAQ">
                                <i class="bi bi-trash"></i>
                            </button>

                        </div>
                    ';
                })

                ->rawColumns([
                    'title',
                    'author',
                    'short_desc',
                    'status',
                    'action'
                ])

                ->make(true);
        }

        return view('admin.testimonials.index');
    }


    /**
     * Get FAQ details for editing.
     */
    public function edit(Request $request, $id)
    {
        $faq = Testimonial::find($id);

        if ($faq) {

            $payload = [
                'id' => $faq->id,
                'title' => $faq->title,
                'author' => $faq->author,
                'rating' => $faq->rating,
                'short_desc' => $faq->short_desc,
                'status' => $faq->status,
            ];

            return response()->json([
                'status' => true,
                'data' => $payload
            ], 200);
        }

        return response()->json([
            'status' => false,
            'message' => 'FAQ not found'
        ], 404);
    }


    /**
     * Store or update FAQ.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id' => 'nullable|integer|exists:faqs,id',

            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'rating' => 'required|integer|max:5',
            'short_desc' => 'required|string',

            'status' => 'nullable|boolean',
        ]);

        $isUpdate = !empty($validated['id']);

        $faq = $isUpdate
            ? Testimonial::findOrFail($validated['id'])
            : new Testimonial();

        $faq->title = $validated['title'];
        $faq->author = $validated['author'];
        $faq->rating = $validated['rating'];
        $faq->short_desc = $validated['short_desc'];
        $faq->status = $request->boolean('status');

        if ($faq->save()) {

            return response()->json([
                'status' => true,
                'message' => $isUpdate
                    ? 'Testimonials Updated Successfully!'
                    : 'Testimonials Added Successfully!',
            ], 200);
        }

        return response()->json([
            'status' => false,
            'message' => 'Something went wrong!'
        ], 500);
    }


    /**
     * Delete Testimonials.
     */
    public function destroy(Request $request, $id)
    {
        $faq = Testimonial::find($id);

        if (!$faq) {
            return response()->json([
                'status' => false,
                'message' => 'Testimonial not found'
            ], 404);
        }

        if ($faq->delete()) {

            return response()->json([
                'status' => true,
                'message' => 'Testimonial Deleted Successfully!'
            ], 200);
        }

        return response()->json([
            'status' => false,
            'message' => 'Something went wrong!'
        ], 500);
    }
}
