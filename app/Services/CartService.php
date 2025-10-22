<?php


namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Core\Currency;
use App\Models\Core\Language;
use App\Models\Product;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CartService
{
    public function index($type) :Collection
    {
        return Cart::query()->with('items')->type($type)->owner()->latest()->get();
    }

    public function prepare($cart = null) :array
    {
        return  [
            'currencies'=> Currency::query()->whereIsActive(1)->get(),
            'languages' => Language::query()->whereIsActive(1)->get(),
            'products'  => Product::query()->withoutTrashed()->whereNull('parent_id')
                ->where('is_visible', 1)
//                ->whereHas('childs')
                ->get()
                ->filter(fn($item) => $item->valid()),
            'cart'  => isset($cart) ? Cart::query()->with('items', 'items.product')->where('id', $cart->id)->first() : null
        ];
    }

    public function store($type, $request) :bool
    {
        try {
            DB::beginTransaction();

            $items = [];

            collect($request->products)->groupBy('base')->each(function ($group) use (&$items){
                $items = collect($group->first())->has('sub')
                    ? array_merge($items, $group->unique('sub')->toArray())
                    : array_merge($items, $group->unique('base')->toArray());
            });

            $discounts = [];
            $taxes     = [];
            foreach (array_keys($request->discount) as $currencyId) {
                $discounts[$currencyId] = [
                    'value' => $request->discount[$currencyId],
                    'type'  => $request->discount_type[$currencyId],
                ];

                $taxes[$currencyId] = [
                    'value' => $request->tax[$currencyId],
                    'type'  => $request->tax_type[$currencyId],
                ];
            }

            $cart = Cart::query()->create([
                'expire_at' => $request->expire_at,
                'note'      => $request->note,
                'type'      => $type,
                'owner_id'  => $request->user()->id,
                'tax'       => json_encode($taxes),
                'discount'  => json_encode($discounts),
            ]);


            foreach ($items as $item){

                $cart->items()->create([
                    'quantity'   => $item['qty'],
                    'product_id' => isset($item['sub']) ? $item['sub'] : $item['base'],
                ]);
            }
            DB::commit();

        }catch (Exception $exception){
            DB::rollBack();
            Log::error($exception->getMessage());
            Log::error("Failed to create new promotion");
            Log::error(json_encode($request->validated()));

            return  false;
        }
        return true;
    }

    public function storeCart($type, $request) :bool
    {
        try {
            DB::beginTransaction();

            $items = [];
            collect($request->products)->groupBy('base')->each(function ($group) use (&$items){
                $items = collect($group->first())->has('sub')
                    ? array_merge($items, $group->unique('sub')->toArray())
                    : array_merge($items, $group->unique('base')->toArray());
            });
            // collect($request->products)->groupBy('base')->each(function ($group) use (&$items){
            //     $items = array_merge($items, $group->unique('base')->toArray());
            // });

            $cart = Cart::query()->create([
                'note'      => $request->note,
                'type'      => $type,
                'owner_id'  => $request->user()->id,
            ]);
            foreach ($items as $item){
                $cart->items()->create([
                    'quantity'   => $item['qty'],
                    // 'product_id' => $item['base'],
                    'product_id' => isset($item['sub']) ? $item['sub'] : $item['base'],

                ]);
            }

            DB::commit();

        }catch (Exception $exception){
            DB::rollBack();
            Log::error($exception->getMessage());
            Log::error("Failed to create new cart");
            Log::error(json_encode($request->validated()));

            return  false;
        }
        return true;
    }

    public function update($type, $request, $promotion) :bool
    {
        try {
            DB::beginTransaction();

            $items = [];


            collect($request->products)->groupBy('base')->each(function ($group) use (&$items){
                $items = collect($group->first())->has('sub')
                    ? array_merge($items, $group->unique('sub')->toArray())
                    : array_merge($items, $group->unique('base')->toArray());
            });

            if (empty($request->cart) && (empty($items) || !isset($items[0]['base']))){
                return  false;
            }

            CartItem::query()->where('cart_id', $promotion->id)->whereNotIn('id', $request->input('cart', []))->delete();

            $discounts = [];
            $taxes     = [];

            foreach (array_keys($request->discount) as $currencyId) {
                $discounts[$currencyId] = [
                    'value' => $request->discount[$currencyId],
                    'type'  => $request->discount_type[$currencyId],
                ];

                $taxes[$currencyId] = [
                    'value' => $request->tax[$currencyId],
                    'type'  => $request->tax_type[$currencyId],
                ];
            }


            $promotion->update([
                'expire_at' => $request->expire_at,
                'note'      => $request->note,
                'type'      => $type,
                'owner_id'  => $request->user()->id,
                'tax'       => $taxes,
                'discount'  => $discounts,
            ]);


            foreach ($items as $item){
                if (isset($item['qty']) && isset($item['base']))
                    CartItem::query()->updateOrCreate([
                        'cart_id' => $promotion->id,
                        'product_id' => isset($item['sub']) ? $item['sub'] : $item['base'],
                    ], ['quantity'   => $item['qty']]);
//                    $promotion->items()->create([
//                        'quantity'   => $item['qty'],
//                        'product_id' => isset($item['sub']) ? $item['sub'] : $item['base'],
//                    ]);
            }
            DB::commit();

        }catch (Exception $exception){
            DB::rollBack();
            Log::error($exception->getMessage());
            Log::error("Failed to update promotion");
            Log::error(json_encode($request->validated()));

            return  false;
        }
        return true;
    }

    public function updateCart($request, $cart) :bool
    {
        try {
            DB::beginTransaction();

            $items = [];

            // collect($request->products)->groupBy('base')->each(function ($group) use (&$items){
            //     $items = array_merge($items, $group->unique('base')->toArray());
            // });
            collect($request->products)->groupBy('base')->each(function ($group) use (&$items){
                $items = collect($group->first())->has('sub')
                    ? array_merge($items, $group->unique('sub')->toArray())
                    : array_merge($items, $group->unique('base')->toArray());
            });
            CartItem::query()->where('cart_id', $cart->id)->delete();

            $cart->update([
                'note'      => $request->note,
            ]);


            foreach ($items as $item){
                if (isset($item['qty']) && isset($item['base']))
                    $cart->items()->create([
                        'quantity'   => $item['qty'],
                        // 'product_id' => $item['base'],
                        'product_id' => isset($item['sub']) ? $item['sub'] : $item['base'],
                    ]);
            }
            DB::commit();

        }catch (Exception $exception){
            DB::rollBack();
            Log::error($exception->getMessage());
            Log::error("Failed to update promotion");
            Log::error(json_encode($request->validated()));

            return  false;
        }
        return true;
    }

    public function delete($promotion)
    {
        return $promotion->delete();
    }
}
