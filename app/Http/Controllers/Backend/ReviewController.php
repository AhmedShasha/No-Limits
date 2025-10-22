<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use App\Services\ReviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function __construct(private readonly ReviewService $reviewService){
        $this->middleware('ableTo:read_review'        )->only('index');
        $this->middleware('ableTo:update_review'      )->only('update');
        $this->middleware('ableTo:delete_review'      )->only('destroy');
    }

    public function index() :View
    {
        $reviews = $this->reviewService->index();
        
        return view('backend.reviews.index', compact('reviews'));
    }

    public function update(Review $review) :RedirectResponse
    {
        return $this->reviewService->update($review)
            ? redirect()->back()->with('success_message', __('backend.success_operation'))
            : redirect()->back()->with('error_message', __('backend.failed_operation'));
    }

    public function destroy(Review $review) :RedirectResponse
    {
        return $this->reviewService->delete($review)
            ? redirect()->back()->with('success_message', __('backend.success_operation'))
            : redirect()->back()->with('error_message', __('backend.failed_operation'));
    }

}
