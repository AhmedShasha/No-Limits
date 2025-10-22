<?php

namespace App\Http\Resources;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductPricingInfoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $hasFlashSale = $this->parentProduct->isFlashSaleActive();
        $flashSaleAmount = $this->parentProduct->flash_sale_amount;

        if ($this->parentProduct->isSimple()){
            $price = $this->parentProduct->frontendPrice;
            $priceAfterSale = $this->parentProduct->displayed_price_after_sale;
        }else{
            $price = optional($this->prices()->where('currency_id', active_currency()->id)->first())->price;

            if (auth('vendor')->user() && auth('vendor')->user()->is_approved){
                $price-=$price * setting('discount', 0) / 100;
            }

            $priceAfterSale = $this->displayed_price($this->parentProduct->applyFlashSale($price));
            $price = $this->displayed_price($price);
        }

        return [
            'has_sale'         => $hasFlashSale,
            'sale_amount'      => $flashSaleAmount,
            'price_after_sale' => $priceAfterSale,
            'price'            => $price,
            'images'           => ProductImagesInfoResource::collection($this->media)
        ];
    }

    private function displayed_price($price): string
    {
        return sprintf('%s %d', currency_symbol(active_currency()->currency), $price < 0 ? 0 : $price);
    }
}
