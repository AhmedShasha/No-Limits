<?php


namespace App\Services;


use App\Events\DeleteProductImages;
use App\Models\Brand;
use App\Models\Product;

class BrandService
{

    public function index()
    {
        return Brand::query()->latest()->get();
    }

    public function trash()
    {
        return Brand::query()->onlyTrashed()->latest()->get();
    }

    public function store($request)
    {
       return Brand::query()->create($request->validated());
    }

    public function update($request, Brand $brand)
    {
       return $brand->update($request->validated());
    }

    public function delete($brand)
    {
        return $brand->delete();
    }

    public function forceDelete($id)
    {
        return Brand::query()->withTrashed()->findOrFail($id)->forceDelete();
    }

    public function restore($id)
    {
        return Brand::query()->onlyTrashed()->findOrFail($id)->restore();
    }

    public function deleteBulk($ids)
    {
        if (empty($ids)) return false;

        event(new DeleteProductImages(Product::query()->whereIn('brand_id', $ids)->pluck('id')->toArray(), false, false, 'brand_id'));
        return Brand::query()->whereIn('id', $ids)->delete();
    }

    public function forceDeleteBulk($ids)
    {
        if (empty($ids)) return false;

        event(new DeleteProductImages(Product::query()->whereIn('brand_id', $ids)->pluck('id')->toArray(), false, true));
        return Brand::query()->onlyTrashed()->whereIn('id', $ids)->forceDelete();
    }


    public function restoreBulk($ids)
    {
        if (empty($ids)) return false;

        event(new DeleteProductImages(Product::query()->whereIn('brand_id', $ids)->pluck('id')->toArray(), true, false, 'brand_id'));
        return Brand::query()->onlyTrashed()->whereIn('id', $ids)->restore();
    }


}
