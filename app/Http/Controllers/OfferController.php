<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OfferController extends Controller
{
    public function offer($invoice_number) :View|RedirectResponse
    {
        $offer = Cart::query()
            ->where('invoice_number', $invoice_number)
            ->where('is_active', true)
            ->withWhereHas('items.product')
            ->first();

        if (!$offer || ($offer->type === Cart::PROMOTION_TYPE && !$offer->isValid()))
            return redirect()->route('home')->with('error', __('frontend.invalid_promotion'));

        if ($offer->type === Cart::GENERAL_TYPE)
            return view("frontend.pages.general-offers", compact('offer'));

        $currency = active_currency();

        $subTotal = 0;

        foreach ($offer->items as $item){

            if ($offer->type === Cart::PROMOTION_TYPE){
                $price = $this->preparePricingForOffer($item, $currency);
                $subTotal += $price;
            }

        }

        $tax          = $offer->taxAmount($currency->id);
        $taxType      = $offer->taxType($currency->id);
        $discount     = $offer->discountAmount($currency->id);
        $discountType = $offer->discountType($currency->id);

        $total = $this->calculateTotalAmount($subTotal, $tax, $taxType, $discount, $discountType, 0);

        return view("frontend.pages.promotion-offers", compact('offer', 'subTotal', 'total'));
    }

    private function calculateTotalAmount($subTotal, $tax, $taxType, $discount, $discountType, $shippingValue) :float|int
    {
        // prepare tax value
        $tax = $taxType === 'percentage' ? min(max($tax, 0), 100) : max($tax, 0);
        $tax = $taxType === 'percentage' ? $subTotal * ($tax / 100) : $tax;

        // prepare discount value
        $discount = $discountType === 'percentage' ? min(max($discount, 0), 100) : max($discount, 0);
        $discount = $discountType === 'percentage' ? $subTotal * ($discount / 100) : $discount;

        return max($subTotal + $tax - $discount + $shippingValue, 0);
    }

    private function preparePricingForOffer($item, $currency)
    {
        $isMain = is_null($item->product->parent_id) && $item->product->isSimple();

        if ($isMain){
            $price = $item->product->final_price * $item->quantity;
        }elseif ($item->product->isSimple()){
            $mainPrice = optional(Product::query()->find($item->product->parent_id)->prices()->where('currency_id', $currency->id)->first())->price;

            $price = (isset($mainPrice) ? max($mainPrice, 0) : 0) * $item->quantity;
        }else{
            $price = $item->product->childPrice(false) * $item->quantity;
        }


        return $price;
    }


}
