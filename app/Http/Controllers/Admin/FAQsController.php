<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Faq;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class FAQsController extends Controller
{
    /**
     * Display FAQs listing.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $query = Faq::query();

            return DataTables::eloquent($query)

                ->addColumn('question', function ($row) {
                    return '<span>' . e($row->question) . '</span>';
                })

                ->addColumn('answer', function ($row) {
                    return '<span>' . e(
                        Str::limit(strip_tags($row->answer), 80)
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
                    'question',
                    'answer',
                    'status',
                    'action'
                ])

                ->toJson();
        }

        return view('admin.faqs.index');
    }


    /**
     * Get FAQ details for editing.
     */
    public function edit(Request $request, $id)
    {
        $faq = Faq::find($id);

        if ($faq) {

            $payload = [
                'id' => $faq->id,
                'question' => $faq->question,
                'answer' => $faq->answer,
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

            'question' => 'required|string|max:255',

            'answer' => 'required|string',

            'status' => 'nullable|boolean',
        ]);

        $isUpdate = !empty($validated['id']);

        $faq = $isUpdate
            ? Faq::findOrFail($validated['id'])
            : new Faq();

        $faq->question = $validated['question'];
        $faq->answer = $validated['answer'];
        $faq->status = $request->boolean('status');

        if ($faq->save()) {

            return response()->json([
                'status' => true,
                'message' => $isUpdate
                    ? 'FAQ Updated Successfully!'
                    : 'FAQ Added Successfully!',
            ], 200);
        }

        return response()->json([
            'status' => false,
            'message' => 'Something went wrong!'
        ], 500);
    }


    /**
     * Delete FAQ.
     */
    public function destroy(Request $request, $id)
    {
        $faq = Faq::find($id);

        if (!$faq) {
            return response()->json([
                'status' => false,
                'message' => 'FAQ not found'
            ], 404);
        }

        if ($faq->delete()) {

            return response()->json([
                'status' => true,
                'message' => 'FAQ Deleted Successfully!'
            ], 200);
        }

        return response()->json([
            'status' => false,
            'message' => 'Something went wrong!'
        ], 500);
    }
}
