<?php

namespace App\Http\Controllers;


use App\Models\Product;


class CartController extends Controller
{
    // get content of cart 
    public function getCartContent()
    {
        $cart = Product::query()
            ->with(['childs' => fn($q) => $q->whereIn('sku', array_column(session('cart', []), 'child')), 
                    'prices', 
                    'childs.prices', 
                    'parentProduct', 
                    '_attributes'])
            ->withAvg('reviews', 'rate')
            ->withCount('reviews')
            ->where('is_visible', true)
            ->whereIn('id', array_keys(session('cart', [])))
            ->get()->filter(fn($item) => $item->valid());
        
        return view('frontend.partials.cart-dropdown', compact('cart'))->render();
    }

}
