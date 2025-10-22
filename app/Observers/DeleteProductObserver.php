<?php

namespace App\Observers;

use Illuminate\Support\Facades\File;

class DeleteProductObserver
{
    public function deleting($model)
    {
        if ($model->isForceDeleting()){
            foreach ($model->products ?? [] as $product){
                foreach ($product->media as $media){
                    $path = $media->getPath();
                    if (File::exists($path))
                        File::delete($path);
                    $media->delete();
                }
            }
        }else{
            $model->products()->delete();
        }
    }

    public function restoring($model)
    {
        $model->products()->restore();
    }
}
