<?php


namespace App\Services;


use App\Models\Attribute;
use App\Models\AttributeOption;
use App\Models\Product;
use App\Models\ProductAttributeValue;
use Illuminate\Support\Str;

class AttributeOptionService
{

    public function index()
    {
        return Attribute::query()->with('options')->get()->chunk(2);
    }

    public function trash()
    {
        return AttributeOption::query()->with('attribute', function ($query){
            $query->withTrashed();
        })->onlyTrashed()->latest()->get()->groupBy('attribute_id');
    }

    public function store($request)
    {
       return AttributeOption::query()->create($request->validated());
    }

    public function update($request, AttributeOption $option)
    {
        if ($option->update($request->validated())){
            $products = ProductAttributeValue::query()->where('attribute_option_id', $option->id)
                ->with(['product' => fn($query) => $query->withTrashed(), 'product.attributes', 'product.parentProduct' => fn($query) => $query->withTrashed()])->get();

            foreach ($products as $product){
                $productVariants = $product->product->parentProduct->variants()->orderByDesc('id')->get()->pluck('id')->toArray();
                $format =  implode('-', array_map(fn($attribute) => sprintf('attr_%s', $attribute), $productVariants));

                foreach ($product->product->attributes as $attribute){
                    $attributeOption = AttributeOption::query()->findOrFail($attribute->attribute_option_id);
                    $format = str_replace('attr_' . $attributeOption->attribute_id, Str::slug($attributeOption->getTranslation('name', 'en')), $format);
                }
                $product->product->update([
                    'sku' => $product->product->parent_id . '-' . $format
                ]);
            }
            return true;
        }

         return false;
    }

    public function delete($option)
    {
        return $option->delete();
    }

    public function forceDelete($id)
    {
        return AttributeOption::query()->withTrashed()->where('id', $id)->forceDelete();
    }

    public function restore($id)
    {
        return AttributeOption::query()->onlyTrashed()->where('id', $id)->restore();
    }

    public function deleteBulk($ids)
    {
        return AttributeOption::query()->whereIn('id', $ids)->delete();
    }

    public function forceDeleteBulk($ids)
    {
        return AttributeOption::query()->onlyTrashed()->whereIn('id', $ids)->forceDelete();
    }


    public function restoreBulk($ids)
    {
        return AttributeOption::query()->onlyTrashed()->whereIn('id', $ids)->restore();
    }
}
