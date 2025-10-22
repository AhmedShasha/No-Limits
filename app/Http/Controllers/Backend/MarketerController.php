<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Core\Admin;
use App\Services\MarketerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MarketerController extends Controller
{
    private MarketerService $marketerService;

    public function __construct(MarketerService $marketerService)
    {
        $this->middleware('ableTo:read_marketer'  )->only('index', 'show');
        $this->middleware('ableTo:read_marketer'  )->only('show');
        $this->middleware('ableTo:read_commission')->only('show');
        $this->middleware('ableTo:update_marketer')->only('update');
        $this->middleware('ableTo:delete_marketer')->only('destroy');

        $this->marketerService = $marketerService;
    }

    public function index(): View
    {
        $marketers = $this->marketerService->listAllMarketers();

        return view('backend.marketer.index', compact('marketers'));
    }

    public function show(Admin $marketer): View
    {
        $data = $this->marketerService->listOrdersAndCommissions($marketer);

        $data['marketer'] = $marketer;

        return view('backend.marketer.show', $data);
    }
    public function update(Admin $marketer): RedirectResponse
    {
        $this->marketerService->changeApprovingStatus($marketer);

        return redirect()->route('marketers.index')->with('success_message', __('backend.success_update'));
    }

    public function destroy(Admin $marketer): RedirectResponse
    {
        return $this->marketerService->deleteMarketer($marketer)
            ? redirect()->route('marketers.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('marketers.index')->with('error_message', __('backend.failed_operation'));

    }
}
