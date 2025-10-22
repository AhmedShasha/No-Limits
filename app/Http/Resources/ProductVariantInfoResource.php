<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class ProductVariantInfoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'   => $this->pivot->attribute_id,
            'name' => $this->name,
            'isColor' => is_color_attribute($this) || Str::contains(Str::lower($this->name), 'color') || Str::contains(Str::lower($this->name), 'لون')
        ];
    }
}
