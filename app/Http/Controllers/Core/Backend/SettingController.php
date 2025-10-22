<?php

namespace App\Http\Controllers\Core\Backend;

use App\Models\Core\Setting;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;


class SettingController extends Controller
{
    public function index()
    {

        $settings = Setting::query()->whereIn('is_visible',  is_developer() ? [1,0] : [1])->get()->groupBy('category');
        $categories = $settings->keys()->toArray();

        return view('backend.setting.general', compact('categories', 'settings'));
    }

    public function save(Request $request)
    {
        foreach ($request->items as $id => $value){
           $item = Setting::query()->find($id);
           if ($item && $item->type !== 'file')
                $item->update(['value' => $value ?? '']);
        }

        foreach ($request->file('items') ?? [] as $name => $file){
            $item = Setting::query()->find($name);
            if ($item){
                $newName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                $path = '/uploads/settings/' . $newName;
                $file->move(public_path('uploads' . DIRECTORY_SEPARATOR . 'settings'), $newName);
                File::delete(public_path(trim($item->value, '/')));
                $item->update(['value' => $path]);
            }
        }

        Cache::forget('setting-social');
        Cache::forget('setting');
        return redirect()->route('setting.general')->with('success_message', __('backend.success_operation'));
    }
}
