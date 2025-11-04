<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\ReviewRequest;
use App\Services\Admin\ReviewService;
use App\Models\Review;
use App\Models\ColumnPreference;
use Session;
use Auth;

class ReviewController extends Controller
{
    protected ReviewService $service;

    public function __construct(ReviewService $service)
    {
        $this->service = $service;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Session::put('page', 'reviews');
        $result = $this->reviewService->reviews();
        if ($result['status'] === 'error') {
            return redirect('admin/dashboard')->with('error_message', $result['message']);
        }

        $reviews = $result['reviews'];
        $reviewsModule = $result['reviewsModule'];
        $columPrefs = ColumnPreference::where('admin_id', Auth::guard('admin')->id())
                                                                ->where('table_name', 'reviews')
                                                                ->first();
                                                                
        $reviewsSavedOrder = $columPrefs ? json_decode($columPrefs->column_order, true) : null;
        $reviewsHiddenCols = $columPrefs ? json_decode($columPrefs->hidden_columns, true) : [];

        return view('admin.reviews.index')->with(compact(
            'reviews', 
            'reviewsModule', 
            'reviewsSavedOrder', 
            'reviewsHiddenCols'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Add Review';
        $review = new Review();
        return view('admin.reviews.add_edit_review'.compact('title', 'review'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ReviewRequest $request)
    {
        $message = $this->reviewService->addEditReview($request);
        return redirect()->route('reviewindex')->with('success_message', $message);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $title = 'Edit Review';
        $review = Review::findOrFail($id);
        return view('admin.reviews.add_edit_review', compact('title', 'review'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ReviewRequest $request, string $id)
    {
        $request->merge(['id' => $id]);
        $message = $this->reviewService->addEditReview($request);
        return redirect()->route('review.index')->with('success_message', $message);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $result = $this->reviewService->deleteReview($id);
        return redirect()->back('review.index')->with('success_message', $result['message']);
    }

    public function updateReviewStatus(Request $request)
    {
        if ($request->ajax()) {
            $data = $request->all();
            $status = $this->reviewService->updateReviewStatus($data);
            return response()->json(['status' => $status, 'review_id' => $data['review_id']]);
        }
    }
}
