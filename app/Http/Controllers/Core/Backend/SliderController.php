<?php

namespace App\Http\Controllers\Core\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\SliderRequest;
use App\Models\Core\Setting;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Spatie\Image\Image;
use Spatie\Image\Manipulations;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class SliderController extends Controller
{

    public function index()
    {
        return view('backend.slider.slider');
    }

    public function listing(Request $request) :array
    {
        $start  = $request->start ?? 0;
        $length = $request->length ?? 10;

        $query = Media::query()
            ->where('collection_name', 'slider')
            ->orderBy('order_column');


        $filter = $query->count();
        $items  = $query->skip($start)->take($length)->get()->toArray();
        $total  = Media::query()->count();

        return [
            'draw'              => $request->draw,
            "recordsTotal"      => $total,
            "recordsFiltered"   => $filter,
            "data"              => $items
        ];
    }

    public function store(SliderRequest $sliderRequest)
    {
        if ($sliderRequest->ajax()){
            try {
                $model = Setting::query()->where('category', 'slider')->first();
                $image = $model->addMediaFromRequest('file')->toMediaCollection('slider');

                $image->setCustomProperty('title', json_encode([app()->getLocale() => $sliderRequest->title]))
                    ->setCustomProperty('status', true)->save();

                Image::load($image->getPath())->fit(Manipulations::FIT_FILL, 500, 500)->save();
                return  response()->json(['status' => true, 'message' => 'success'], 200);

            }catch (\Exception $e){
                Log::error("Uploading Error");
                Log::error($e->getMessage());
                return  response()->json(['status' => false, 'message' => $e->getMessage()], 500);
            }
        }
        return false;
    }


}
