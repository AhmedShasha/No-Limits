<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CouponRequest;
use App\Models\Coupon;
use App\Services\CategoryService;
use App\Services\Core\AdminService;
use App\Services\CouponService;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CouponController extends Controller
{
    public function __construct(private readonly CouponService $couponService
        , private readonly ProductService $productService
        , private readonly AdminService $adminService
        , private readonly CategoryService $categoryService)
    {
        $this->middleware('ableTo:read_coupon')->only('index', 'show');
        $this->middleware('ableTo:create_coupon')->only('create', 'store');
        $this->middleware('ableTo:update_coupon')->only('edit', 'update');
        $this->middleware('ableTo:delete_coupon')->only('destroy');
    }

    public function index(Request $request) :View
    {
        $isMarketer = $request->user()->isMarketer;

        $coupons = $this->couponService->listAllCoupons($request, $isMarketer);

        return view('backend.coupons.index' . ($isMarketer ? '-marketer' : ''), compact('coupons'));
    }

    public function create() :View
    {
        $products   = $this->productService->listProducts();

        $categories = $this->categoryService->listCategories();

        $marketers  = $this->adminService->listMarketers();

        return view('backend.coupons.create', compact('products', 'categories', 'marketers'));
    }


    public function show(Coupon $coupon, Request $request): View
    {
        $isMarketer = $request->user()->isMarketer;

        $couponUsages = $this->couponService->getCouponUsages($coupon, $isMarketer);

        return view('backend.coupons.show', compact('coupon', 'couponUsages'));
    }

    public function store(CouponRequest $couponRequest) :RedirectResponse
    {
        $status  = $this->couponService->createCoupon($couponRequest);

        return $status
            ? redirect()->route('coupons.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('coupons.index')->with('error_message', __('backend.failed_operation'));
    }

    public function edit(Coupon $coupon, Request $request) :View|RedirectResponse
    {
        $isMarketer = $request->user()->isMarketer;

        if ($isMarketer){
            if ($request->user()->id === $coupon->marketer_id)
                return view('backend.coupons.edit-marketer', compact( 'coupon'));

            return redirect()->route('coupons.index')->with('error_message', __('backend.failed_operation'));
        }

        $products   = $this->productService->listProducts();

        $categories = $this->categoryService->listCategories();

        $marketers  = $this->adminService->listMarketers();

        $coupon = $coupon->load('products', 'categories', 'marketer');

        return view('backend.coupons.edit', compact('products', 'categories', 'marketers', 'coupon'));
    }

    public function update(CouponRequest $couponRequest, Coupon $coupon) :RedirectResponse
    {
        $status  = $this->couponService->updateCoupon($coupon, $couponRequest);

        return $status
            ? redirect()->route('coupons.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('coupons.index')->with('error_message', __('backend.failed_operation'));
    }

    public function destroy(Coupon $coupon) :RedirectResponse
    {
        return $this->couponService->deleteCoupon($coupon)
            ? redirect()->route('coupons.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('coupons.index')->with('error_message', __('backend.failed_operation'));

    }
}
