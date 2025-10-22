<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\PromotionRequest;
use App\Models\Cart;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PromotionController extends Controller
{
    private string $type = 'promotion';
    public function __construct(private readonly CartService $cartService)
    {
        $this->middleware('ableTo:read_promotion'  )->only('index');
        $this->middleware('ableTo:create_promotion')->only('create', 'store', 'show');
        $this->middleware('ableTo:update_promotion')->only('edit', 'update');
        $this->middleware('ableTo:delete_promotion')->only('destroy');
    }

    public function index() :View
    {
        $promotions = $this->cartService->index($this->type);
        return view('backend.cart.promotion.index', ['items' => $promotions]);
    }

    public function create() :View
    {
        return view('backend.cart.promotion.create', $this->cartService->prepare());
    }

    public function store(PromotionRequest $request) :RedirectResponse
    {
        $status = $this->cartService->store($this->type, $request);

        return $status
            ? redirect()->route('promotions.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('promotions.index')->with('error_message', __('backend.failed_operation'));
    }

    public function edit(Cart $promotion) :View
    {
        $this->authorize('update', $promotion);

        return view('backend.cart.promotion.edit', $this->cartService->prepare($promotion));
    }

    public function update(PromotionRequest $request, Cart $promotion) :RedirectResponse
    {
        $this->authorize('update', $promotion);

        $status = $this->cartService->update($this->type, $request, $promotion);

        return $status
            ? redirect()->route('promotions.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('promotions.index')->with('error_message', __('backend.failed_operation'));
    }

    public function show(Cart $promotion) :View
    {
        $this->authorize('view', $promotion);

        return view('backend.cart.promotion.show', $this->cartService->prepare($promotion));
    }

    public function destroy(Cart $promotion) :RedirectResponse
    {
        $this->authorize('delete', $promotion);

        $status = $this->cartService->delete($promotion);

        return $status
            ? redirect()->route('promotions.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('promotions.index')->with('error_message', __('backend.failed_operation'));
    }

}
