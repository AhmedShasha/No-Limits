<?php


namespace App\Services;

use App\Models\FlashSale;
use App\Models\Product;
use Illuminate\Support\Facades\Log;

class FlashSaleService
{
    public function activeFlashSale($activeOnly = false) :array
    {
        $flashSale = FlashSale::query()->with('products')
            ->when($activeOnly, fn($query) => $query
                ->where('is_active', true)
                ->where('start', '<=', now())
                ->where('end', '>', now()))
            ->first();

        $products = $flashSale?->products->filter(fn($item) => $item->valid());

        return [
            'flashSale' => $flashSale,
            'flashSaleProducts'  => $products
        ];
    }

    public function update($request) :bool
    {
        try {
            $flashSale = FlashSale::query()->updateOrCreate(['id' => 1], [
                'is_active'       => $request->is_active,
                'start'           => $request->start,
                'end'             => $request->end,
                'discount_amount' => $request->discount_amount,
            ]);

            $productIds = array_column($request->products, 'base');

            Product::query()->where('flash_sale_id', $flashSale->id)
                ->update([
                    'flash_sale_id'  => null,
                    'flash_sale_end' => now()->subYear()->toDateTimeString()
                ]);

            Product::query()->whereIn('id', $productIds)->update([
                'flash_sale_discount_type'   => 'percentage',
                'flash_sale_discount_amount' => $flashSale->discount_amount,
                'flash_sale_start'           => $request->start,
                'flash_sale_end'             => $flashSale->is_active ? $request->end : now()->subYear()->toDateTimeString(),
                'flash_sale_id'              => $flashSale->id,
            ]);

            return true;
        }catch (\Exception $exception){
            Log::error($exception->getMessage());

            return false;
        }
    }

}
