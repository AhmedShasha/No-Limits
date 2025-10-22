<?php

namespace App\Http\Controllers\Core\Backend;

use App\Http\Controllers\Controller;
use App\Models\Core\Currency;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    public function index()
    {
        return view('backend.setting.currency');
    }

    public function currencies(Request $request)
    {
        $start = $request->start;
        $length = $request->length;

        $search = $request->get('search')['value'];

        $query  = Currency::query()->where('currency', 'like', "%$search%");

        $filter = $query->count();
        $items  = $query->orderByDesc('is_active')->skip($start)->take($length)->with('countries')->get()->toArray();

        $total = Currency::query()->count();
        return response()->json([
            'draw' => $request->draw,
            "recordsTotal" => $total,
            "recordsFiltered" => $filter,
            "data" => $items
        ], 200);
    }

    public function update(Request $request)
    {
        if ($request->ajax()){
            if ($currency = Currency::query()->where('id', $request->id)->first()){
                if($currency->is_active){
                    if (Currency::query()->whereIsActive(1)->count() === 1)
                        return response()->json(['message' => __('backend.cannot_disable_all_currencies'), 'status' => false], 200);
                }
                $currency->update([
                    'is_active' => !$currency->is_active
                ]);
            }
            return response()->json(['message' => __('backend.success_operation'), 'status' => true], 200);
        }
        abort(404);
    }
}
