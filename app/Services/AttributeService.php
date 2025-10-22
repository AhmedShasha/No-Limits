<?php


namespace App\Services;


use App\Models\Attribute;
use Illuminate\Support\Facades\DB;

class AttributeService
{

    public function index()
    {
        return Attribute::query()->withCount(['variants' => fn($q) => $q->withTrashed()])->latest()->get();
    }

    public function trash()
    {
        return Attribute::query()->onlyTrashed()->latest()->get();
    }

    public function store($request)
    {
       return Attribute::query()->create($request->validated());
    }

    public function update($request, Attribute $attribute)
    {
       return $attribute->update($request->validated());
    }

    public function delete($attribute)
    {
        return DB::table('product_variants')->where('attribute_id', $attribute->id)->count() === 0 && !$attribute->is_configurable
            ? $attribute->delete()
            : false;
    }

    public function forceDelete($id)
    {
        return Attribute::query()->withTrashed()->where('id', $id)->forceDelete();
    }

    public function restore($id)
    {
        return Attribute::query()->onlyTrashed()->where('id', $id)->restore();
    }

    public function deleteBulk($ids)
    {
        return DB::table('product_variants')->whereIn('attribute_id', $ids)->count() === 0
            ? Attribute::query()->where('is_configurable', 0)->whereIn('id', $ids)->delete()
            : false;
    }

    public function forceDeleteBulk($ids)
    {
        return Attribute::query()->onlyTrashed()->whereIn('id', $ids)->forceDelete();
    }


    public function restoreBulk($ids)
    {
        return Attribute::query()->onlyTrashed()->whereIn('id', $ids)->restore();
    }
}
