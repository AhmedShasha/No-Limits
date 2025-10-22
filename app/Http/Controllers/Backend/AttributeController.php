<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\AttributeRequest;
use App\Models\Attribute;
use App\Models\Core\Language;
use App\Services\AttributeService;
use Illuminate\Http\Request;

class AttributeController extends Controller
{
    private AttributeService $attributeService;

    public function __construct(AttributeService $attributeService)
    {
        $this->middleware('ableTo:read_attribute'  )->only('index', 'trash');
        $this->middleware('ableTo:create_attribute')->only('create', 'store');
        $this->middleware('ableTo:update_attribute')->only('edit', 'update');
        $this->middleware('ableTo:delete_attribute')->only('destroy', 'deleteBulk');
        $this->middleware('ableTo:restore_attribute')->only('restore', 'restoreBulk');
        $this->middleware('ableTo:force_delete_attribute')->only('forceDelete', 'forceDeleteBulk');

        $this->attributeService = $attributeService;
    }

    public function index()
    {
        $attributes = $this->attributeService->index();

        return view('backend.attribute.index', compact('attributes'));
    }

    public function trash()
    {
        $attributes = $this->attributeService->trash();

        return view('backend.attribute.trash', compact('attributes'));
    }

    public function create()
    {
        $languages = Language::query()->whereIsActive(1)->get();

        return view('backend.attribute.create', compact('languages'));
    }

    public function store(AttributeRequest $request)
    {
        $this->attributeService->store($request);

        return redirect()->route('attributes.index')->with('success_message', __('backend.success_operation'));
    }

    public function edit(Attribute $attribute)
    {
        $languages = Language::query()->whereIsActive(1)->get();

        return view('backend.attribute.edit', compact('languages', 'attribute'));
    }

    public function update(AttributeRequest $request, Attribute $attribute)
    {
        $status = $this->attributeService->update($request, $attribute);

        return $status
            ? redirect()->route('attributes.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('attributes.index')->with('error_message', __('backend.failed_operation'));

    }

    public function destroy(Attribute $attribute)
    {
        return $this->attributeService->delete($attribute)
            ? redirect()->route('attributes.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('attributes.index')->with('error_message', __('backend.failed_operation'));
    }

    public function forceDelete($id)
    {
        return $this->attributeService->forceDelete($id)
            ? redirect()->route('attributes.trash')->with('success_message', __('backend.success_operation'))
            : redirect()->route('attributes.trash')->with('error_message', __('backend.failed_operation'));
    }

    public function restore($id)
    {
        return $this->attributeService->restore($id)
            ? redirect()->route('attributes.trash')->with('success_message', __('backend.success_operation'))
            : redirect()->route('attributes.trash')->with('error_message', __('backend.failed_operation'));
    }

    public function deleteBulk(Request $request)
    {
        $ids = explode(',', $request->input('deletedIds'));
        return $this->attributeService->deleteBulk($ids)
            ? redirect()->route('attributes.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('attributes.index')->with('error_message', __('backend.failed_operation'));
    }

    public function forceDeleteBulk(Request $request)
    {
        $ids = explode(',', $request->input('deletedIds'));
        return $this->attributeService->forceDeleteBulk($ids)
            ? redirect()->route('attributes.trash')->with('success_message', __('backend.success_operation'))
            : redirect()->route('attributes.trash')->with('error_message', __('backend.failed_operation'));
    }

    public function restoreBulk(Request $request)
    {
        $ids = explode(',', $request->input('restoredIds'));
        return $this->attributeService->restoreBulk($ids)
            ? redirect()->route('attributes.trash')->with('success_message', __('backend.success_operation'))
            : redirect()->route('attributes.trash')->with('error_message', __('backend.failed_operation'));
    }
}
