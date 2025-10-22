<?php


namespace App\Services;


use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Spatie\Image\Image;
use Spatie\Image\Manipulations;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class ImageService
{
    public function upload($product) :void
    {
        try {
            $image = $product->addMediaFromRequest('file')
                ->toMediaCollection('images');

            $image->setCustomProperty('name', $product->name . ' - ' . $product->sku)->setCustomProperty('status', true)->save();

            Image::load($image->getPath())->fit(Manipulations::FIT_FILL, 500, 500)->save();
        }catch (\Exception $e){
            Log::error("Uploading Error");
            Log::error($e->getMessage());
        }
    }

    public function listingImages(Request $request) :array
    {
        $start  = $request->start ?? 0;
        $length = $request->length ?? 10;

        $products = Product::query()->select('id')->where('id', $request->product)
            ->orWhere('parent_id', $request->product)->pluck('id')->toArray();

        $query = Media::query()->where('model_type', Product::class)
            ->whereIn('model_id', $products)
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



    public function changeStatus($request) :bool
    {
        if ($media = Media::query()->where('id', $request->id)->first()){
            $status = true;
            if ($media->hasCustomProperty('status')){
                $status = !((bool) $media->getCustomProperty('status'));
            }
            $media->forgetCustomProperty('status');
            $media->setCustomProperty('status', $status);
            $media->save();
            return true;
        }
        return false;
    }

    public function changeTitle($request) :bool
    {
        if ($media = Media::query()->where('id', $request->id)->first()){
            $title = $request->get('title', '');
            $titles = json_decode($media->getCustomProperty('title'), 1);
            $titles[app()->getLocale()] = $title;
            $media->setCustomProperty('title', json_encode($titles));
            $media->save();
            return true;
        }
        return false;
    }



    public function changeOrder($request) :bool
    {
        if ($media = Media::query()->where('id', $request->id)->first()){
            if ($request->has('order') && is_numeric($request->input('order')))
            $media->update([
                'order_column' => $request->order
            ]);
            return true;
        }
        return false;
    }

    public function delete($request)
    {
        if ($media = Media::query()->where('id', $request->id)->first()){
            if (File::exists($media->getPath())){
                File::delete($media->getPath());
                File::delete(dirname($media->getPath()));
                $media->delete();
            }
            return true;
        }
        return false;
    }

}
