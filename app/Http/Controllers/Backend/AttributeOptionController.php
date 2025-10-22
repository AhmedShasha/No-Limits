<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\AttributeOptionRequest;
use App\Models\Attribute;
use App\Models\AttributeOption;
use App\Models\Core\Language;
use App\Services\AttributeOptionService;
use Illuminate\Http\Request;

class AttributeOptionController extends Controller
{
    private AttributeOptionService $attributeOptionService;

    public function __construct(AttributeOptionService $attributeOptionService)
    {
        $this->middleware('ableTo:read_attribute-options'  )->only('index', 'trash');
        $this->middleware('ableTo:create_attribute-options')->only('create', 'store');
        $this->middleware('ableTo:update_attribute-options')->only('edit', 'update');
        $this->middleware('ableTo:delete_attribute-options')->only('destroy', 'deleteBulk');
        $this->middleware('ableTo:restore_attribute-options')->only('restore', 'restoreBulk');
        $this->middleware('ableTo:force_delete_attribute-options')->only('forceDelete', 'forceDeleteBulk');

        $this->attributeOptionService = $attributeOptionService;
    }

    public function index()
    {
        $chunks = $this->attributeOptionService->index();

        return view('backend.attribute-option.index', compact('chunks'));
    }

    public function trash()
    {
        $attributes = $this->attributeOptionService->trash();

        return view('backend.attribute-option.trash', compact('attributes'));
    }

    public function create()
    {
        $languages = Language::query()->whereIsActive(1)->get();
        $attributes = Attribute::query()->select('name', 'id')
            ->whereNot('code', no_attribute())
            ->get();

        return view('backend.attribute-option.create', compact('languages', 'attributes'));
    }

    public function store(AttributeOptionRequest $request)
    {
        $this->attributeOptionService->store($request);

        return redirect()->route('attribute-options.index')->with('success_message', __('backend.success_operation'));
    }

    public function edit(AttributeOption $attributeOption)
    {
        $languages = Language::query()->whereIsActive(1)->get();
        $attributes = Attribute::query()->select('name', 'id')
            ->whereNot('code', no_attribute())->get();

        return view('backend.attribute-option.edit', compact('languages', 'attributeOption', 'attributes'));
    }

    public function update(AttributeOptionRequest $request, AttributeOption $attributeOption)
    {
        $status = $this->attributeOptionService->update($request, $attributeOption);

        return $status
            ? redirect()->route('attribute-options.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('attribute-options.index')->with('error_message', __('backend.failed_operation'));

    }

    public function destroy(AttributeOption $attributeOption)
    {
        return $this->attributeOptionService->delete($attributeOption)
            ? redirect()->route('attribute-options.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('attribute-options.index')->with('error_message', __('backend.failed_operation'));
    }

    public function forceDelete($id)
    {
        return $this->attributeOptionService->forceDelete($id)
            ? redirect()->route('attribute-options.trash')->with('success_message', __('backend.success_operation'))
            : redirect()->route('attribute-options.trash')->with('error_message', __('backend.failed_operation'));
    }

    public function restore($id)
    {
        return $this->attributeOptionService->restore($id)
            ? redirect()->route('attribute-options.trash')->with('success_message', __('backend.success_operation'))
            : redirect()->route('attribute-options.trash')->with('error_message', __('backend.failed_operation'));
    }

    public function deleteBulk(Request $request)
    {
        $ids = explode(',', $request->input('deletedIds'));
        return $this->attributeOptionService->deleteBulk($ids)
            ? redirect()->route('attribute-options.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('attribute-options.index')->with('error_message', __('backend.failed_operation'));
    }

    public function forceDeleteBulk(Request $request)
    {
        $ids = explode(',', $request->input('deletedIds'));
        return $this->attributeOptionService->forceDeleteBulk($ids)
            ? redirect()->route('attribute-options.trash')->with('success_message', __('backend.success_operation'))
            : redirect()->route('attribute-options.trash')->with('error_message', __('backend.failed_operation'));
    }

    public function restoreBulk(Request $request)
    {
        $ids = explode(',', $request->input('restoredIds'));
        return $this->attributeOptionService->restoreBulk($ids)
            ? redirect()->route('attribute-options.trash')->with('success_message', __('backend.success_operation'))
            : redirect()->route('attribute-options.trash')->with('error_message', __('backend.failed_operation'));
    }
}
