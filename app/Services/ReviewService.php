<?php

namespace App\Services;

use App\Models\Review;
use Illuminate\Pagination\LengthAwarePaginator;

class ReviewService
{
    public function index() :LengthAwarePaginator
    {
        return Review::query()->with('reviewer', 'product')
            ->withWhereHas('product', fn($query) => $query->withoutTrashed())
            ->latest()->paginate(setting('pagination', 10));
    }

    public function update($review) :bool
    {
       return $review->update([
           'status' => !$review->status
       ]);
    }

    public function delete($review) :bool
    {
        return $review->delete();
    }

}
