<?php

namespace App\Http\Controllers\Core\Backend;

use App\Http\Controllers\Controller;
use App\Models\Core\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{

    public function index()
    {
        return view('backend.setting.country');
    }

    public function countries(Request $request)
    {
        $start = $request->start;
        $length = $request->length;

        $search = $request->get('search')['value'];

        $query  = Country::query()
            ->where('name', 'like', "%$search%")
            ->orWhere('native', 'like', "%$search%")
            ->orWhere('continent', 'like', "%$search%")
            ->orWhere('continent_code', 'like', "%$search%");

        $filter = $query->count();
        $items  = $query->orderByDesc('is_active')->skip($start)->take($length)->get()->toArray();

        $total = Country::query()->count();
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
            if ($country = Country::query()->where('id', $request->id)->first()){
                if($country->is_active){
                    if (Country::query()->whereIsActive(1)->count() === 1 ||
                        in_array(app()->getLocale(), $country->languages->pluck('code')->toArray()))
                        return response()->json(['message' => __('backend.cannot_disable_all_countries'), 'status' => false], 200);
                }

                $country->update([
                    'is_active' => !$country->is_active
                ]);
            }
            return response()->json(['message' => __('backend.success_operation'), 'status' => true], 200);
        }
       return false;
    }
}
