<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Core\Vendor;
use App\Services\VendorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VendorController extends Controller
{
    public function __construct(private readonly VendorService $vendorService)
    {
        $this->middleware('ableTo:read_vendor')->only('index');
        $this->middleware('ableTo:update_vendor')->only('update');
        $this->middleware('ableTo:delete_vendor')->only('destroy');
    }

    public function index(Request $request) :View
    {
        $vendors = $this->vendorService->index($request);

        return view('backend.vendors.index', compact('vendors'));
    }

    public function update(Vendor $vendor) :RedirectResponse
    {
        return $this->vendorService->update($vendor)
            ? redirect()->route('vendors.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('vendors.index')->with('error_message', __('backend.failed_operation'));

    }

    public function destroy(Vendor $vendor) :RedirectResponse
    {
        return $this->vendorService->delete($vendor)
            ? redirect()->route('vendors.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('vendors.index')->with('error_message', __('backend.failed_operation'));

    }
}
