<?php

namespace App\Http\Resources;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class ProductInfoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        $data = [];
        if (!$this->isStandAloneProduct()){
            foreach ($this->variants as $variant){
                $data[$variant->pivot->attribute_id] = [
                    'name' => $variant->name,
                    'options' => [],
                    'isColor' => is_color_attribute($variant) || Str::contains(Str::lower($variant->name), 'color') || Str::contains(Str::lower($variant->name), 'لون')
                ];

                foreach ($this->childs as $child){
                    foreach ($child->attributes as $attribute){
                        if ($attribute->option->attribute_id === $variant->pivot->attribute_id){;
                            if (!in_array($attribute->option->id, array_column($data[$variant->pivot->attribute_id]['options'], 'optionId')))
                                $value = $attribute->option->getTranslation('name', 'en');
                                if ($data[$variant->pivot->attribute_id]['isColor'] && preg_match('/^[a-f0-9]{3,6}$/i', trim($value, '#'))){
                                    $value = sprintf('#%s', trim($value, '#'));
                                }
                                $data[$variant->pivot->attribute_id]['options'][] = [
                                    'baseProductId' => $this->id,
                                    'subProductId'  => $child->id,
                                    'attributeId'   => $attribute->option->attribute_id,
                                    'optionId'      => $attribute->option->id,
                                    'value'         => $value,
                                    'aliasName'     => $attribute->option->name,
                                    'isDefault'     => $this->def->id === $child->id
                                ];
                        }
                    }
                }
            }
        }

        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'description' => $this->description,
            'variants'    => $data,
            'images' => $this->whenLoaded('media', function (){
                return ProductImagesInfoResource::collection($this->media);
            }),
            'childImages' => isset($this->def->media) ? ProductImagesInfoResource::collection($this->def->media) : [],
            'price'       => $this->frontendPrice,
            'has_sale'    => $this->isFlashSaleActive(),
            'sale_amount' => $this->flash_sale_amount,
            'price_after_sale' => $this->displayed_price_after_sale,
            'isSimple'    => $this->isSimple(),
            'is_out_of_stock'    => $this->is_out_of_stock,
            'reviews_avg_full'  => implode('', ($this->reviews_count > 1) ? array_map(fn($item) => '<i class="fas fa-star"></i>', range(1, floor($this->reviews_avg_rate))) : []),
            'reviews_avg_half'  => implode('', ($this->reviews_avg_rate - floor($this->reviews_avg_rate)) > 0 ? array_map(fn($item) => '<i class="fas fa-star-half fa-flip-horizontal"></i>', range(1, ceil($this->reviews_avg_rate - floor($this->reviews_avg_rate)))) : []),
            'reviews_avg_empty' => implode('', array_map(fn($item) => '<i class="fal fa-star"></i>', range(1, 5 - ceil($this->reviews_avg_rate)))),
            'count'             => $this->reviews_count,
            'count_reviews'     => __('frontend.customer_reviews', ['count' => $this->reviews_count]),
        ];
    }
}
