<?php


namespace App\Services;


use App\Events\DeleteProductImages;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\File;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class CategoryService
{

    public function index()
    {
        return Category::query()->with('media', 'parentCategory')->latest()->get();
    }

    public function trash()
    {
        return Category::query()->with(['media', 'parentCategory' => fn($q) => $q->withTrashed()])->onlyTrashed()->latest()->get();
    }

    public function listCategories(): Collection
    {
        return Category::query()->whereNull('parent_id')
            ->with('subCategories')
            ->select('id', 'name', 'parent_id')
            ->get();
    }

    public function store($request)
    {
        $category = Category::query()->create($request->validated());
        if ($request->hasFile('file') && !empty($request->file('file')))
            $category->addMediaFromRequest('file')->toMediaCollection('categories');
        return $category;
    }

    public function update($request, Category $category)
    {
        $state = $category->update($request->validated());
        if ($request->hasFile('file') && !empty($request->file('file'))){
            if ($media = $category?->media?->first()){
                if (File::exists($media->getPath())){
                    File::delete($media->getPath());
                    File::delete(dirname($media->getPath()));
                }
                $media->delete();
            }

            $category->addMediaFromRequest('file')->toMediaCollection('categories');
        }

        return $state;
    }

    public function delete($category)
    {
        $childCategories = Category::query()->withTrashed()->where('parent_id', $category->id);
        $childCategoriesArr = $childCategories->pluck('id')->toArray();

        event(new DeleteProductImages(Product::query()
            ->whereIn('category_id', [$category->id, ...$childCategoriesArr])->pluck('id')
            ->toArray(), false, false, 'category_id'));

        $childCategories->delete();
        return $category->delete();
    }

    public function forceDelete($id)
    {
        $category = Category::query()->withTrashed()->findOrFail($id);

        $childCategories = Category::query()->withTrashed()->where('parent_id', $category->id);
        $childCategoriesArr = $childCategories->pluck('id')->toArray();

        $images = Media::query()->where('model_type', Category::class)
            ->whereIn('model_id', [$category->id, ...$childCategoriesArr])->get();

        foreach ($images as $image) {
            if (File::exists($image->getPath())){
                File::delete($image->getPath());
                File::delete(dirname($image->getPath()));
            }
            $image->delete();
        }

        $childCategories->delete();

        event(new DeleteProductImages(Product::query()->whereIn('category_id',  [$category->id, ...$childCategoriesArr])->pluck('id')->toArray(), false, true));
        return $category->forceDelete();
    }

    public function restore($id)
    {
        $category = Category::query()->withTrashed()->findOrFail($id);

        event(new DeleteProductImages(Product::query()->whereIn('category_id', [$category->id])->pluck('id')->toArray(), true, false, 'category_id'));

        if (!is_null($category->parent_id))
            Category::query()->withTrashed()->where('id', $category->parent_id)->restore();

        return $category->restore();
    }

    public function deleteBulk($ids)
    {
        if (empty($ids)) return false;

        $categories = Category::query()->whereIn('id', $ids)->orWhereIn('parent_id', $ids);

        event(new DeleteProductImages(Product::query()->whereIn('category_id', $categories->pluck('id')->toArray())->pluck('id')->toArray(), false, false, 'category_id'));

        return $categories->delete();
    }

    public function forceDeleteBulk($ids)
    {
        if (empty($ids)) return false;

        $categories = Category::query()->withTrashed()->whereIn('id', $ids)->orWhereIn('parent_id', $ids);
        $categoriesArr = $categories->pluck('id')->toArray();

        $images = Media::query()->where('model_type', Category::class)
            ->whereIn('model_id', $categoriesArr)->get();
        foreach ($images as $image) {
            if (File::exists($image->getPath())){
                File::delete($image->getPath());
                File::delete(dirname($image->getPath()));
                $image->delete();
            }
        }

        event(new DeleteProductImages(Product::query()->whereIn('category_id', $categoriesArr)->pluck('id')->toArray(), false, true));

        return $categories->forceDelete();
    }

    public function restoreBulk($ids)
    {
        if (empty($ids)) return false;

        $categories = Category::query()->onlyTrashed()->whereIn('id', $ids)->get();
        foreach ($categories as $category){
            event(new DeleteProductImages(Product::query()->where('category_id', $category->id)->pluck('id')->toArray(), true, false, 'category_id'));

            if (!is_null($category->parent_id))
                Category::query()->withTrashed()->where('id', $category->parent_id)->restore();

            $category->restore();
        }
        return true;
    }
}
