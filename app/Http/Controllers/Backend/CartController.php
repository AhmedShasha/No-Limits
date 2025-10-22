<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CartInvoiceRequest;
use App\Models\Cart;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;


class CartController extends Controller
{
    private string $type = 'general';
    public function __construct(private readonly CartService $cartService)
    {
        $this->middleware('ableTo:read_cart'  )->only('index');
        $this->middleware('ableTo:create_cart')->only('create', 'store', 'show');
        $this->middleware('ableTo:update_cart')->only('edit', 'update');
        $this->middleware('ableTo:delete_cart')->only('destroy');
    }

    public function index() :View
    {
        $cart = $this->cartService->index($this->type);

        return view('backend.cart.cart.index', ['items' => $cart]);
    }

    public function create() :View
    {
        return view('backend.cart.cart.create', $this->cartService->prepare());
    }

    public function store(CartInvoiceRequest $request) :RedirectResponse
    {
        $status = $this->cartService->storeCart($this->type, $request);

        return $status
            ? redirect()->route('carts.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('carts.index')->with('error_message', __('backend.failed_operation'));
    }

    public function edit(Cart $cart) :View
    {
        $this->authorize('update', $cart);

        return view('backend.cart.cart.edit', $this->cartService->prepare($cart));
    }

    public function update(CartInvoiceRequest $request, Cart $cart) :RedirectResponse
    {
        $this->authorize('update', $cart);

//        dd($request->all());
        $status = $this->cartService->updateCart($request, $cart);

        return $status
            ? redirect()->route('carts.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('carts.index')->with('error_message', __('backend.failed_operation'));
    }

    public function show(Cart $cart) :View
    {
        $this->authorize('view', $cart);

        return view('backend.cart.cart.show', $this->cartService->prepare($cart));
    }

    public function destroy(Cart $cart) :RedirectResponse
    {
        $this->authorize('delete', $cart);

        $status = $this->cartService->delete($cart);

        return $status
            ? redirect()->route('carts.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('carts.index')->with('error_message', __('backend.failed_operation'));
    }

}
