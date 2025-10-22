<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductChildAttributeInfoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
          'option_id'    => $this->id,
          'value'        => optional($this->option)->name,
          'attribute_id' => optional($this->option)->attribute_id,
          'attribute'    => optional($this->option->attribute)->name,
        ];
    }
}
