<?php


namespace App\Services;


use App\Models\Attribute;
use App\Models\AttributeOption;
use App\Models\Category;
use App\Models\Core\Country;
use App\Models\Core\Language;
use App\Models\Product;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProductService
{
    public function setup(Request $request) :array
    {
        try {
            DB::beginTransaction();

            $file = $request->file('feature_image');
            $path = null;

            if ($file){
                $newName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                $path = '/uploads/products/' . $newName;
                $file->move(public_path('uploads' . DIRECTORY_SEPARATOR . 'products'), $newName);
            }

            $product = Product::query()->create([
                'sku'                   => $request->sku,
                'name'                  => $request->name,
                'description'           => $request->description,
                'is_new'                => $request->is_new,
                'is_visible'            => $request->is_visible,
                'is_best'               => $request->is_best,
                'is_default'            => $request->is_default,
                'quantity_is_important' => $request->quantity_is_important,
                'can_apply_coupons'     => $request->can_apply_coupons,
                'category_id'           => $request->category,
                'brand_id'              => $request->brand,
                'quantity'              => $request->quantity,
                'code'                  => $request->code,
                'type'                  => $request->type,
                'parent_id'             => $request->parent_id,
                'video_url'             => $request->video_url,
                'feature_image'         => $path
            ]);


            $product->tags()->attach($request->tags);

            $defaultAttribute = Attribute::query()
                ->where('is_configurable', 1)
                ->where('code', no_attribute())
                ->first(); //no attribute "لا يوجد"
            if (in_array($defaultAttribute->id, $request->variants)){
                $product->variants()->attach($defaultAttribute->id);

                if ($product->type === Product::COMPOSITE_TYPE)
                    $product->update(['type' => 'simple']);
            }else{
                $product->variants()->attach($request->variants);
            }

            foreach ($request->vat ?? [] as $country => $taxes)
                foreach ($taxes as $currency => $tax){
                    $product->taxes()->create([
                        'country_id' => $country,
                        'currency_id' => $currency,
                        'value' => $tax
                    ]);
                }

            DB::commit();
            return ['status' => true, 'product' => $product];
        }catch (Exception $exception){
            DB::rollBack();
            Log::error("Failed To Create Product In Setup Phase");
            Log::error($exception->getMessage());
            return ['status' => false, 'product' => null];
        }
    }

    public function all(Request $request) : LengthAwarePaginator
    {
        return Product::query()
            ->with(['meta', 'variants', 'taxes', 'tags', 'brand' => fn($q) => $q->withTrashed(), 'category'  => fn($q) => $q->withTrashed(), 'attributes', 'videos'])
            ->whereNull('parent_id')
            ->when($request->filled('sort'), function (Builder $query) use ($request){
                 $query->orderBy('created_at', Str::lower($request->input('sort')) === 'latest' ? 'desc' : 'asc');
            },fn($q) => $q->latest())->when($request->filled('category'), function (Builder $query) use ($request){
                $query->whereHas('category', function (Builder $query) use ($request){
                    //$query->whereJsonContains('name->' . app()->getLocale(), $request->input('category'));
                    $query->where('name', 'LIKE', '%'.$request->input('category').'%');
                });
            })->when($request->filled('search'), function (Builder $query) use ($request){
                //$query->whereJsonContains('name->' . app()->getLocale(), $request->input('search'))->orWhereJsonContains('name->' . app()->getLocale(), $request->input('search'));
                $query->where('name', 'LIKE', '%'.$request->input('search').'%')
                    ->orWhere('description', 'LIKE', '%'.$request->input('search').'%')
                    ->orWhere('code', 'LIKE', '%'.$request->input('search').'%');
            })->paginate(setting('pagination', 10));
    }

    public function trash() : array|Collection
    {
        return Product::query()
            ->with('category', fn($query) => $query->withTrashed())
            ->with('brand', fn($query) => $query->withTrashed())
            ->onlyTrashed()->latest()->get();
    }

    public function getProductById($id) :Model
    {
        return Product::query()
            ->with(['meta','variants', 'videos', 'variants.options', 'prices', 'taxes', 'customPrices', 'comparisonTable',
                'childs', 'childs.prices', 'childs.prices.currency', 'childs.prices.country', 'childs.attributes', 'taxes', 'tags', 'brand',
                'attributes', 'attributes.option', 'attributes.option.attribute', 'category', 'attributes', 'videos', 'reviews'])
            ->where('id', $id)
            ->first();
    }
    public function show(Product $product) :array
    {
        $product    = $this->getProductById($product->id);
        $countries  = Country::query()->with('currencies', fn($q) => $q->where('is_active', 1))->where('is_active', 1)->get();
        $languages  = Language::query()->whereIsActive(1)->orderBy('code')->get();
        $tags       = (new TagService())->index();
        $brands     = (new BrandService())->index();
        $attributes = (new AttributeService())->index();
        $categories = Category::query()->whereNull('parent_id')->with('subCategories')->get();
        $productTags     = $product->tags->pluck('id')->toArray();
        $productVariants = $product->variants->pluck('id')->toArray();
        $languagesArray = $languages->pluck('native', 'code')->toArray();

        return compact('product', 'productVariants', 'productTags', 'languagesArray', 'categories', 'countries', 'languages', 'tags', 'brands', 'attributes');
    }
    public function addNewVariant(Request $request, Product $product) :bool
    {
        try {
            DB::beginTransaction();

            $newChildProduct = Product::query()->updateOrCreate(
                ['sku'                  => $request->sku], [
                /*'is_default'            => Product::query()->where('is_default', 1)
                                                           ->where('parent_id', $product->id)->count() === 0,*/
                'is_default'            => 1,
                'category_id'           => $product->category_id,
                'brand_id'              => $product->brand_id,
                'quantity'              => $request->quantity,
                'type'                  => $product->type,
                'parent_id'             => $product->id,
            ]);

            foreach ($request->variants ?? [] as $attribute => $option){
                $newChildProduct->attributes()->create([
                    'attribute_option_id' => $option
                ]);
            }

            foreach ($request->price ?? [] as $country => $prices){
                foreach ($prices as $currency => $price){
                    $newChildProduct->prices()->create([
                        'country_id'  => $country,
                        'currency_id' => $currency,
                        'price' => $price,
                    ]);
                }
            }


            DB::commit();
            return true;
        }catch (Exception $exception){
            DB::rollBack();
            Log::error("Failed To Create Chile Product");
            Log::error($exception->getMessage());
            return false;

        }
    }
    public function updateBaseInformation(Request $request, Product $product) :bool
    {
        try {
            DB::beginTransaction();

            $path = $product->feature_image;

            if ($request->hasFile('feature_image')){
                $file = $request->file('feature_image');
                if ($file){
                    $newName = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                    $path = '/uploads/products/' . $newName;
                    $file->move(public_path('uploads' . DIRECTORY_SEPARATOR . 'products'), $newName);
                    $old_path = public_path(str_replace('/', DIRECTORY_SEPARATOR, $product->feature_image));
                    if (File::exists($old_path))
                        File::delete($old_path);
                }
            }

            $product->update([
                'sku'                   => $request->sku,
                'is_new'                => $request->is_new,
                'is_visible'            => $request->is_visible,
                'is_best'               => $request->is_best,
                'is_out_of_stock'       => $request->is_out_of_stock,
                'is_default'            => $request->is_default,
                'can_apply_coupons'     => $request->can_apply_coupons,
                'quantity_is_important' => $request->quantity_is_important,
                'category_id'           => $request->category,
                'brand_id'              => $request->brand,
                'type'                  => $request->type,
                'video_url'             => $request->video_url,
                'feature_image'         => $path,
            ]);

            // update all childs
            Product::query()->where('parent_id', $product->id)->update([
                'category_id'           => $product->category_id,
                'brand_id'              => $product->brand_id,
                'type'                  => $product->type,
            ]);

            $product->tags()->sync($request->tags);

            $defaultAttribute = Attribute::query()
                ->where('is_configurable', 1)
                ->where('code', no_attribute())
                ->first(); //no attribute "لا يوجد"
            if (in_array($defaultAttribute->id, $request->variants)){
                $product->variants()->sync($defaultAttribute->id);

                if ($product->type === Product::COMPOSITE_TYPE)
                    $product->update(['type' => 'simple']);

            }else{
                $product->variants()->sync($request->variants);
                foreach ($product->childs as $child){
                    $productVariants = $child->parentProduct->variants()->orderByDesc('id')->get()->pluck('id')->toArray();
                    $format =  implode('-', array_map(fn($attribute) => sprintf('attr_%s', $attribute), $productVariants));

                    foreach ($child->attributes as $attribute){
                        $attributeOption = AttributeOption::query()->findOrFail($attribute->attribute_option_id);
                        $format = str_replace('attr_' . $attributeOption->attribute_id, Str::slug($attributeOption->getTranslation('name', 'en')), $format);
                    }

                    $child->update([
                        'sku' => $child->parent_id . '-' . $format
                    ]);
                }
            }

            $product->taxes()->delete();
            foreach ($request->vat ?? [] as $currency => $value)
                $product->taxes()->attach($currency, ['value' => $value]);

            DB::commit();
            return true;
        }catch (Exception $exception){
            DB::rollBack();
            Log::error("Failed To Update Base Product Information");
            Log::error($exception->getMessage());
            return false;
        }
    }

    public function updateDescriptionInformation(Request $request, Product $product) :bool
    {
        try {
            DB::beginTransaction();
            $product->update([
                'name'              => $request->name,
                'description'       => $request->description,
            ]);

            DB::commit();
            return true;
        }catch (Exception $exception){
            DB::rollBack();
            Log::error("Failed To Update Description Product Information");
            Log::error($exception->getMessage());
            return false;
        }
    }

    public function updateMetaInformation(Request $request, Product $product) :bool
    {
        try {
            DB::beginTransaction();

            $product->meta()->update([
                'meta_title'           => $request->meta_title,
                'meta_description'     => $request->meta_description,
                'meta_keywords'        => implode(',', $request->meta_keywords),
            ]);

            DB::commit();
            return true;
        }catch (Exception $exception){
            DB::rollBack();
            Log::error("Failed To Update Meta Product Information");
            Log::error($exception->getMessage());
            return false;
        }
    }

    public function updatePriceInformation(Request $request, Product $product) :bool
    {

        try {
            DB::beginTransaction();

            $product->prices()->delete();
            foreach ($request->price ?? [] as $country => $prices){
                foreach ($prices as $currency => $price){
                    $product->prices()->create([
                        'country_id'  => $country,
                        'currency_id' => $currency,
                        'price' => $price,
                    ]);
                }
            }

            DB::commit();
            return true;
        }catch (Exception $exception){
            DB::rollBack();
            Log::error("Failed To Update Main Product Price Information");
            Log::error($exception->getMessage());
            return false;
        }
    }

    public function updateTaxInformation(Request $request, Product $product) :bool
    {
        try {
            DB::beginTransaction();

            $product->taxes()->delete();
            foreach ($request->vat ?? [] as $country => $taxes)
                foreach ($taxes as $currency => $tax){
                    $product->taxes()->create([
                        'country_id' => $country,
                        'currency_id' => $currency,
                        'value' => $tax
                    ]);
                }

            DB::commit();
            return true;
        }catch (Exception $exception){
            DB::rollBack();
            Log::error("Failed To Update Main Product Price Information");
            Log::error($exception->getMessage());
            return false;
        }
    }
    public function updateVideos(Request $request, Product $product) :bool
    {
        try {
            DB::beginTransaction();

            $product->videos()->delete();
            foreach ($request->urls ?? [] as $index => $links)
                foreach ($links as $key => $url){
                    $product->videos()->create([
                        'url' => $url,
                    ]);
                }

            DB::commit();
            return true;
        }catch (Exception $exception){
            DB::rollBack();
            Log::error("Failed To Update Main Product Videos Information");
            Log::error($exception->getMessage());
            return false;
        }
    }

    public function updateCustomPriceInformation(Request $request, Product $product) :bool
    {
        try {
            DB::beginTransaction();
            $product->customPrices()->delete();
            foreach ($request->prices ?? [] as $customPrice)
                if (!is_null($customPrice['custom_quantity']) && !is_null($customPrice['custom_impact'])){
                    $product->customPrices()->create([
                        'quantity' => $customPrice['custom_quantity'],
                        'impact' => $customPrice['custom_impact'],
                    ]);
                }

            DB::commit();
            return true;
        }catch (Exception $exception){
            DB::rollBack();
            Log::error("Failed To Update Main Product Custom Prices Information");
            Log::error($exception->getMessage());
            return false;
        }
    }

    public function updateComparisonTableInformation(Request $request, Product $product) :bool
    {
        try {
            DB::beginTransaction();
            $product->comparisonTable()->delete();
            foreach ($request->comparisons ?? [] as $i => $comparisonItem)
                foreach (array_chunk($comparisonItem, 2, true) as $item) {
                    $itemValues = array_values($item);
                    $key = array_key_first($item);
                    if (is_null($itemValues[0]) && is_null($itemValues[1])) continue;
                    $locale = explode('-', $key)[1];
                    $product->comparisonTable()->create([
                        'locale' => $locale,
                        'key'    => $itemValues[0],
                        'value'  => $itemValues[1]
                    ]);
                }

            DB::commit();
            return true;
        }catch (Exception $exception){
            DB::rollBack();
            Log::error("Failed To Update Main Product Custom Prices Information");
            Log::error($exception->getMessage());
            return false;
        }
    }




    public function updateProductVariantInformation(Request $request, Product $product) :bool
    {
        try {
            DB::beginTransaction();

           $product->update([
                'sku'       => $request->sku,
                'quantity'  => $request->quantity,
            ]);

           $product = $product->fresh();

            $product->attributes()->delete();
            foreach ($request->variants ?? [] as $attribute => $option){
                $product->attributes()->create([
                    'attribute_option_id' => $option
                ]);
            }

            $product->prices()->delete();
            foreach ($request->price ?? [] as $country => $prices){
                foreach ($prices as $currency => $price){
                    $product->prices()->create([
                        'country_id'  => $country,
                        'currency_id' => $currency,
                        'price' => $price,
                    ]);
                }
            }

            DB::commit();
            return true;
        }catch (Exception $exception){
            DB::rollBack();
            Log::error("Failed To Update Chile Product");
            Log::error($exception->getMessage());
            return false;
        }
    }

    public function listProducts(): Collection
    {
        return Product::query()->whereNull('parent_id')
            ->select('id', 'name', 'sku')
            ->where('type', Product::SIMPLE_TYPE)
            ->get();
    }

    public function delete($product)
    {
        return $product->delete();
    }

    public function forceDeleteProductVariant(Product $product)
    {
        return Product::query()->withTrashed()->findOrFail($product->id)->forceDelete();
    }
    public function forceDelete($id)
    {
        return Product::query()->withTrashed()->findOrFail($id)->forceDelete();
    }

    public function restore($id)
    {
        return Product::query()->onlyTrashed()->findOrFail($id)->restore();
    }

    public function deleteBulk($ids)
    {
        return Product::query()->whereIn('id', $ids)->delete();
    }

    public function forceDeleteBulk($ids)
    {
        try {
            $status = Product::query()->onlyTrashed()->whereIn('id', $ids)->forceDelete();
            delete_product_media($ids);
        }catch (Exception $exception){
            Log::error($exception->getMessage());
            return false;
        }
        return $status;
    }

    public function restoreBulk($ids)
    {
        return Product::query()->onlyTrashed()->whereIn('id', $ids)->restore();
    }

}
