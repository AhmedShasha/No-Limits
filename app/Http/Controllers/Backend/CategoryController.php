<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Models\Core\Language;
use App\Services\CategoryService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    private CategoryService $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->middleware('ableTo:read_category'        )->only('index', 'trash');
        $this->middleware('ableTo:create_category'      )->only('create', 'store');
        $this->middleware('ableTo:update_category'      )->only('edit', 'update');
        $this->middleware('ableTo:delete_category'      )->only('destroy', 'deleteBulk');
        $this->middleware('ableTo:restore_category'     )->only('restore', 'restoreBulk');
        $this->middleware('ableTo:force_delete_category')->only('forceDelete', 'forceDeleteBulk');

        $this->categoryService = $categoryService;
    }

    public function index()
    {
        $categories = $this->categoryService->index();
        return view('backend.category.index', compact('categories'));
    }

    public function trash()
    {
        $categories = $this->categoryService->trash();

        return view('backend.category.trash', compact('categories'));
    }

    public function create()
    {
        $languages = Language::query()->whereIsActive(1)->get();
        $mainCategories = Category::query()->whereNull('parent_id')->get();
        return view('backend.category.create', compact('languages', 'mainCategories'));
    }

    public function store(CategoryRequest $request)
    {
        $this->categoryService->store($request);

        return redirect()->route('category.index')->with('success_message', __('backend.success_operation'));
    }


    public function edit(Category $category)
    {
        $languages = Language::query()->whereIsActive(1)->get();
        $mainCategories = Category::query()->whereNull('parent_id')->get();

        return view('backend.category.edit', compact('languages', 'category', 'mainCategories'));
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $status = $this->categoryService->update($request, $category);

        return $status
            ? redirect()->route('category.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('category.index')->with('error_message', __('backend.failed_operation'));

    }

    public function destroy(Category $category)
    {
        return $this->categoryService->delete($category)
            ? redirect()->route('category.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('category.index')->with('error_message', __('backend.failed_operation'));
    }

    public function forceDelete($category)
    {
        return $this->categoryService->forceDelete($category)
            ? redirect()->route('category.trash')->with('success_message', __('backend.success_operation'))
            : redirect()->route('category.trash')->with('error_message', __('backend.failed_operation'));
    }

    public function restore($category)
    {
        return $this->categoryService->restore($category)
            ? redirect()->route('category.trash')->with('success_message', __('backend.success_operation'))
            : redirect()->route('category.trash')->with('error_message', __('backend.failed_operation'));
    }


    public function deleteBulk(Request $request)
    {
        $ids = explode(',', $request->input('deletedIds'));
        return $this->categoryService->deleteBulk($ids)
            ? redirect()->route('category.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('category.index')->with('error_message', __('backend.failed_operation'));
    }


    public function forceDeleteBulk(Request $request)
    {
        $ids = explode(',', $request->input('deletedIds'));
        return $this->categoryService->forceDeleteBulk($ids)
            ? redirect()->route('category.trash')->with('success_message', __('backend.success_operation'))
            : redirect()->route('category.trash')->with('error_message', __('backend.failed_operation'));
    }

    public function restoreBulk(Request $request)
    {
        $ids = explode(',', $request->input('restoredIds'));
        return $this->categoryService->restoreBulk($ids)
            ? redirect()->route('category.trash')->with('success_message', __('backend.success_operation'))
            : redirect()->route('category.trash')->with('error_message', __('backend.failed_operation'));
    }

}
