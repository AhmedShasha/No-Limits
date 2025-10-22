<?php

namespace App\Http\Controllers\Backend;

use App\Enums\PayoutStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\PayoutRequest;
use App\Models\Payout;
use App\Services\Core\AdminService;
use App\Services\payoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PayoutController extends Controller
{
    public function __construct(private readonly payoutService $payoutService, private readonly AdminService $adminService)
    {
        $this->middleware('ableTo:read_payout')->only('index');
        $this->middleware('ableTo:create_payout')->only('create', 'store');
        $this->middleware('ableTo:update_payout')->only('edit', 'update');
        $this->middleware('ableTo:delete_payout')->only('destroy');
    }

    public function index(Request $request) :View
    {
        $isMarketer = $request->user()->isMarketer;

        $payouts = $this->payoutService->listAllPayouts($request, $isMarketer);

        return view('backend.payouts.index' . ($isMarketer ? '-marketer' : ''),compact('payouts'));
    }

    public function create() :View
    {
        $marketers  = $this->adminService->listMarketers();

        return view('backend.payouts.create', compact('marketers'));
    }

    public function store(PayoutRequest $payoutRequest): RedirectResponse
    {
        return $this->payoutService->addNewPayout($payoutRequest)
            ? redirect()->route('payouts.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('payouts.index')->with('error_message', __('backend.failed_operation'));
    }

    public function edit(Payout $payout): View|RedirectResponse
    {
        if ($payout->status !== PayoutStatus::PENDING->value)
            return redirect()->route('payouts.index')->with('error_message', __('backend.failed_operation'));

        return view('backend.payouts.edit', compact('payout'));
    }

    public function update(PayoutRequest $payoutRequest, Payout $payout): RedirectResponse
    {
        return $this->payoutService->updatePayout($payoutRequest, $payout)
            ? redirect()->route('payouts.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('payouts.index')->with('error_message', __('backend.failed_operation'));
    }

    public function destroy(Payout $payout) :RedirectResponse
    {
        return $this->payoutService->delete($payout)
            ? redirect()->route('payouts.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('payouts.index')->with('error_message', __('backend.failed_operation'));

    }
}
