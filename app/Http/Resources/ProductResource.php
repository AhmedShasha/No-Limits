<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return  [
            'id'            => $this->id,
            'name'          => $this->name,
            'reviews_count' => $this->reviews_count,
            'reviews_avg'   => round($this->reviews_avg_rate, 2),
            'price'         => $this->FrontendPrice,
            'feature_image' => url($this->feature_image),
            'code'          => $this->code,
        ];
    }
}
