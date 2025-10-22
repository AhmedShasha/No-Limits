<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(private readonly OrderService $orderService)
    {
        $this->middleware('ableTo:read_order'        )->only('index', 'show');
        $this->middleware('ableTo:update_order'      )->only('update');
    }
    public function index(Request $request) :View
    {
        $orders = $this->orderService->index($request);
        return view('backend.orders.index', compact('orders'));
    }

    public function show(Order $order) :View
    {
        $order = $this->orderService->show($order);
        return view('backend.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order) :RedirectResponse
    {
        return $this->orderService->update($request, $order)
        ? redirect()->route('orders.show', $order->id)->with('success_message', __('backend.success_operation'))
        : redirect()->route('orders.show', $order->id)->with('error_message', __('backend.failed_operation'));
    }
}
