<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\FlashSaleRequest;
use App\Models\Product;
use App\Services\FlashSaleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FlashSaleController extends Controller
{
    public function __construct(private readonly FlashSaleService $flashSaleService)
    {
        $this->middleware('ableTo:read_flash-sale'  )->only('index');
        $this->middleware('ableTo:update_flash-sale')->only('edit', 'update');
    }

    public function index() :View
    {
        $sale = $this->flashSaleService->activeFlashSale();

        $sale['products'] = Product::query()->where([
            'is_visible' => true,
            'parent_id'  => null,
        ])->get()->filter(fn($item) => $item->valid());

        return view('backend.flash-sale.index', $sale);
    }

    public function update(FlashSaleRequest $request) :RedirectResponse
    {
        $status = $this->flashSaleService->update($request);

        return $status
            ? redirect()->route('flash-sale.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('flash-sale.index')->with('error_message', __('backend.failed_operation'));
    }
}
