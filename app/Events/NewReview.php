<?php

namespace App\Events;

use App\Models\Review;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewReview
{
    use Dispatchable, SerializesModels;

    /**
     * @param Review $review
     */
    public function __construct(public readonly Review $review){}

}
