<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\BrandRequest;
use App\Models\Brand;
use App\Models\Core\Language;
use App\Services\BrandService;
use Illuminate\Http\Request;

class BrandController extends Controller
{

    private BrandService $brandService;

    public function __construct(BrandService $brandService)
    {
        $this->middleware('ableTo:read_brand'  )->only('index', 'trash');
        $this->middleware('ableTo:create_brand')->only('create', 'store');
        $this->middleware('ableTo:update_brand')->only('edit', 'update');
        $this->middleware('ableTo:delete_brand')->only('destroy', 'deleteBulk');
        $this->middleware('ableTo:restore_brand')->only('restore', 'restoreBulk');
        $this->middleware('ableTo:force_delete_brand')->only('forceDelete', 'forceDeleteBulk');

        $this->brandService = $brandService;
    }

    public function index()
    {
        $brands = $this->brandService->index();

        return view('backend.brand.index', compact('brands'));
    }

    public function trash()
    {
        $brands = $this->brandService->trash();

        return view('backend.brand.trash', compact('brands'));
    }

    public function create()
    {
        $languages = Language::query()->whereIsActive(1)->get();

        return view('backend.brand.create', compact('languages'));
    }

    public function store(BrandRequest $request)
    {
        $this->brandService->store($request);

        return redirect()->route('brand.index')->with('success_message', __('backend.success_operation'));
    }

    public function edit(Brand $brand)
    {
        $languages = Language::query()->whereIsActive(1)->get();

        return view('backend.brand.edit', compact('languages', 'brand'));
    }

    public function update(BrandRequest $request, Brand $brand)
    {
        $status = $this->brandService->update($request, $brand);

        return $status
            ? redirect()->route('brand.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('brand.index')->with('error_message', __('backend.failed_operation'));

    }

    public function destroy(Brand $brand)
    {
        return $this->brandService->delete($brand)
            ? redirect()->route('brand.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('brand.index')->with('error_message', __('backend.failed_operation'));
    }

    public function forceDelete($id)
    {
        return $this->brandService->forceDelete($id)
            ? redirect()->route('brand.trash')->with('success_message', __('backend.success_operation'))
            : redirect()->route('brand.trash')->with('error_message', __('backend.failed_operation'));
    }

    public function restore($id)
    {
        return $this->brandService->restore($id)
            ? redirect()->route('brand.trash')->with('success_message', __('backend.success_operation'))
            : redirect()->route('brand.trash')->with('error_message', __('backend.failed_operation'));
    }

    public function deleteBulk(Request $request)
    {
        $ids = explode(',', $request->input('deletedIds'));
        return $this->brandService->deleteBulk($ids)
            ? redirect()->route('brand.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('brand.index')->with('error_message', __('backend.failed_operation'));
    }

    public function forceDeleteBulk(Request $request)
    {
        $ids = explode(',', $request->input('deletedIds'));
        return $this->brandService->forceDeleteBulk($ids)
            ? redirect()->route('brand.trash')->with('success_message', __('backend.success_operation'))
            : redirect()->route('brand.trash')->with('error_message', __('backend.failed_operation'));
    }

    public function restoreBulk(Request $request)
    {
        $ids = explode(',', $request->input('restoredIds'));
        return $this->brandService->restoreBulk($ids)
            ? redirect()->route('brand.trash')->with('success_message', __('backend.success_operation'))
            : redirect()->route('brand.trash')->with('error_message', __('backend.failed_operation'));
    }
}
