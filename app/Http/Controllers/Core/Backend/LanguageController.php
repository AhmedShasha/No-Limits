<?php

namespace App\Http\Controllers\Core\Backend;

use App\Http\Controllers\Controller;
use App\Models\Core\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class LanguageController extends Controller
{
    public function index()
    {
        return view('backend.setting.language');
    }

    public function languages(Request $request)
    {
        $start = $request->start;
        $length = $request->length;

        $search = $request->get('search')['value'];

        $query  = Language::query()
            ->where('code', 'like', "%$search%")
            ->orWhere('name', 'like', "%$search%")
            ->orWhere('native', 'like', "%$search%");

        $filter = $query->count();
        $items  = $query->orderByDesc('is_active')->skip($start)->take($length)->with('countries')->get()->toArray();

        $total = Language::query()->count();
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
            if ($language = Language::query()->where('id', $request->id)->first()){
                if($language->is_active){
                    if (Language::query()->whereIsActive(1)->count() === 1 || app()->getLocale() === $language->code)
                        return response()->json(['message' => __('backend.cannot_disable_current_locale'), 'status' => false], 200);
                }
                if($language->code === 'en'){
                    return response()->json(['message' => __('backend.english_language_is_required_to_start_working_here'), 'status' => false], 200);
                }
                $language->update([
                    'is_active' => !$language->is_active
                ]);
            }
            return response()->json(['message' => __('backend.success_operation'), 'status' => true], 200);
        }
        abort(404);
    }
}
