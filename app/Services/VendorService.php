<?php


namespace App\Services;


use App\Models\Core\Vendor;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class VendorService
{
    public function index($request) :LengthAwarePaginator
    {
        $sort = Str::lower($request->input('sort', 'desc'));
        $search = $request->search;
        return Vendor::query()->with('media')->when($request->filled('search'), function ($query) use ($search){
                $query->where('name', 'like', "%$search%")->orWhere('code', $search)->orWhere('phone', $search)->orWhere('email', 'like', "%$search%");
            })->latest()->paginate(setting('pagination', 10));
    }

    public function update($vendor)
    {
        return $vendor->update([
            'is_approved' => !$vendor->is_approved
        ]);
    }

    public function delete($vendor)
    {
        Media::query()->where('model_type', Vendor::class)
            ->whereIn('model_id', $vendor->id)->each(function ($media){
                $path = $media->getPath();
                if (File::exists($path))
                    File::delete($path);
            });

        return $vendor->delete();
    }

}
