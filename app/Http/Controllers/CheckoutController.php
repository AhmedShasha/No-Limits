<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Events\NewOrder;
use App\Models\Cart;
use App\Models\Core\Currency;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\CurrencyExchange;
use App\Models\CustomPrice;
use App\Models\Order;
use App\Models\Product;
use App\Models\Tax;
use App\Rules\GoogleRecaptchaVerification;
use App\Services\Payment\PaymentGatewayFactory;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:web,vendor');
    }

    private function calculateProductImpact($product, $quantity) :float
    {
        $impact = 0;

        if (request()->user('vendor'))
            return $impact;

        $maxAmountRange = CustomPrice::query()
            ->where('product_id', $product->id)
            ->where('quantity', '>=', $quantity)
            ->orderBy('quantity','asc')
            ->first();
        if ($maxAmountRange){
            if ($maxAmountRange->quantity == $quantity){
                $impact = $maxAmountRange->impact;
            }else{
                $minAmountRange = CustomPrice::query()
                    ->where('product_id', $product->id)
                    ->where('quantity', '<=', $quantity)
                    ->orderBy('quantity','desc')
                    ->first();
                if ($minAmountRange)
                    $impact = $minAmountRange->impact;
            }
        }else{
            $minAmountRange = CustomPrice::query()
                ->where('product_id', $product->id)
                ->where('quantity', '<=', $quantity)
                ->orderBy('quantity','desc')
                ->first();

            if ($minAmountRange)
                $impact = $minAmountRange->impact;
        }

        return  $impact;
    }

    public function checkoutOffer($offer, Request $request)
    {
        $offer = Cart::query()
            ->where('is_active', true)
            ->where('type', Cart::PROMOTION_TYPE)
            ->withWhereHas('items.product')
            ->findOrFail($offer);

        if (!$offer->isValid())
            return redirect()->route('home')->with('error', __('frontend.invalid_promotion'));

        $items = [];
        $subTotal = 0;

        $currency = active_currency();

        foreach ($offer->items as $item){
            if ($item->product->is_out_of_stock) continue;

            $isMain = is_null($item->product->parent_id) && $item->product->isSimple();

            if ($isMain){
                $price = $item->product->final_price * $item->quantity;
            }elseif ($item->product->isSimple()){
                $mainPrice = optional(Product::query()->find($item->product->parent_id)->prices()->where('currency_id', $currency->id)->first())->price;

                $price = (isset($mainPrice) ? max($mainPrice, 0) : 0) * $item->quantity;
            }else{
                $price = $item->product->childPrice(false) * $item->quantity;
            }

            $subTotal+= $price;

            $items[] = [
                'name'     => $isMain ? $item->product->name : $item->product->parentProduct->name,
                'quantity' => $item->quantity,
                'price'    => $price
             ];
        }

        $tax          = $offer->taxAmount($currency->id);
        $taxType      = $offer->taxType($currency->id);
        $discount     = $offer->discountAmount($currency->id);
        $discountType = $offer->discountType($currency->id);

        $shippingValue = max(setting('shipping_value', 0), 0);

        $total = $this->calculateTotalAmount($subTotal, $tax, $taxType, $discount, $discountType, $shippingValue);

        $currency = Currency::query()->with('countries')->where('id', active_currency()->id)->first();

        $countries = $currency->countries;

        $me = $request->user();

        $cod_tax = 0;
//        $taxObj = Tax::query()->where('currency_id', active_currency()->id)->first();
//
//        if ($taxObj && $taxObj->cod_vat && $taxObj->cod_vat > 0){
//            $cod_tax = $taxObj->cod_vat;
//        }


        return view('frontend.pages.checkout2', [
            'offer'     => $offer,
            'items'     => $items,
            'me'        => $me,
            'countries' => $countries,
            'cod_vat'   => sprintf('%s %s', isRtl() ? $cod_tax : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : $cod_tax),
            'subTotal'  => sprintf('%s %s', isRtl() ? $subTotal : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : $subTotal),
            'shipping'  => sprintf('%s %s', isRtl() ? $shippingValue : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : $shippingValue),
            'tax'       => $offer->tax_formatted,
            'discount'  => $offer->discount_formatted,
//            'discount'  => sprintf('%s %s', isRtl() ? $discount : ($discountType === 'percentage' ? '%' : currency_symbol(active_currency()->currency)), isRtl() ? ($discountType === 'percentage' ? '%' : currency_symbol(active_currency()->currency)) : $discount),
//            'tax'       => sprintf('%s %s', isRtl() ? $tax : ($taxType === 'percentage' ? '%' : currency_symbol(active_currency()->currency)), isRtl() ? ($taxType === 'percentage' ? '%' : currency_symbol(active_currency()->currency)) : $tax),
            'total'     => sprintf('%s %s', isRtl() ? $total : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : $total),
            'total_with_cod' => sprintf('%s %s', isRtl() ? $total + $cod_tax : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : $total + $cod_tax),
        ]);

    }

    public function payOffer($offer, Request $request)
    {
        $offer = Cart::query()
            ->where('is_active', true)
            ->where('type', Cart::PROMOTION_TYPE)
            ->withWhereHas('items.product')
            ->findOrFail($offer);

        if (!$offer->isValid())
            return redirect()->route('home')->with('error', __('frontend.invalid_promotion'));

        if (empty($offer->items))
            return redirect()->route('shop')->with('error', __('frontend.please_add_products_to_cart_first'));

        $request->validate([
            'recaptcha' => ['required', new GoogleRecaptchaVerification()],
            'country'   => ['required', Rule::exists('countries', 'name')],
            'city'      => ['required', 'string', 'min:2'],
            'address1'  => ['required', 'string', 'min:2'],
            'address2'  => ['nullable', 'string', 'min:2'],
            'phone'     => ['required', 'string'],
            'note'      => ['nullable', 'string', 'min:2'],
            'method'    => ['required', Rule::in(array_keys(country_payment_method()))]
        ]);

        try {
            DB::beginTransaction();

            $items = [];
            $subTotal = 0;

            foreach ($offer->items as $item){

                if ($item->product->is_out_of_stock) continue;


                $isMain = is_null($item->product->parent_id) && $item->product->isSimple();

                if ($isMain){
                    $unitPrice = $item->product->final_price * $item->quantity;
                }elseif ($item->product->isSimple()){
                    $mainPrice = $item->product->parentProduct->final_price * $item->quantity;

                    $unitPrice = (isset($mainPrice) ? max($mainPrice, 0) : 0) * $item->quantity;
                }else{
                    $unitPrice = $item->product->childPrice(false) * $item->quantity;
                }

                $subTotal+= $unitPrice;

                $items[$item->product->id] = [
                    'product_id' => $item->product->id,
                    'quantity'   => $item->quantity,
                    'unit_price' => $unitPrice
                ];
            }

            $currencyId = active_currency()->id;

            $taxValue = $this->calculateTotalTaxAmount($subTotal, $offer->taxAmount($currencyId), $offer->taxType($currencyId));

            $discount = $this->calculateTotalDiscountAmount($subTotal, $offer->discountAmount($currencyId), $offer->discountType($currencyId));

            $shippingValue = setting('shipping_value', 0);

            $user = $request->user();

            $cod_tax = 0;

            $tax = Tax::query()->where('currency_id', active_currency()->id)->first();

            if ($request->get('method') === PaymentMethod::CASH_ON_DELIVERY->value){
                if ($tax->cod_vat && $tax->cod_vat > 0){
                    $cod_tax = $tax->cod_vat;
                }
            }

            $order = Order::query()->create([
                'currency_id'      => $currencyId,
                'status'           => OrderStatus::PENDING->value,
                'discount'         => $discount,
                'orderable_type'   => get_class($user),
                'orderable_id'     => $user->id,
                'shipping'         => $request->only('country', 'city', 'address1', 'address2', 'phone', 'note', 'method'),
                'tax'              => $taxValue + $cod_tax,
                'amount'           => $subTotal,
                'shipping_amount'  => $shippingValue
            ]);

            foreach ($items as $id => $item){
                $order->items()->create($item);
            }

            $order->payment()->create([
                'amount' => $order->amount + $order->tax + $order->shipping_amount - $order->discount,
                'status' => PaymentStatus::PENDING,
                'payment_method' => $request->get('method')
            ]);

            if ($order->payment->payment_method !== PaymentMethod::CASH_ON_DELIVERY->value){
                $gateway = PaymentGatewayFactory::create($order->currency->currency);
                $payment = optional($gateway)->process($order);
                if ($gateway && is_array($payment)){
                    $order->payment->update(['payment_id' => $payment['orderId']]);

                    DB::commit();

                    return redirect()->away($payment['url']);
                }

                throw new Exception("Invalid Payment Gateway");
            }else{
                DB::commit();
                event(new NewOrder($order));
            }

            return redirect()->route('account')
                ->with('success', __('frontend.success_operation'))
                ->withFragment('nav-orders')
                ->with('isOrder', true);

        }catch (Exception $exception){
            DB::rollBack();

            Log::error('Failed to checkout offer ' . $offer->id);

            Log::error($exception->getMessage());

            return redirect()->back()->withInput()->with('error', __('frontend.failed_operation'));
        }
    }

    public function checkout(Request $request) :View|RedirectResponse
    {
        $items = session('cart', []);

        if (empty($items))
            return redirect()->route('shop')->with('error', __('frontend.please_add_products_to_cart_first'));

        $hasCouponCode = session('cart.coupon.id') && session('cart.coupon.code');
        $coupon        = Coupon::query()->find(session('cart.coupon.id'));

        if ($hasCouponCode && !$coupon){
            session()->forget('cart.coupon.id');
            session()->forget('cart.coupon.code');
        }

        $products = Product::query()
            ->with(['childs' => fn($q) => $q->whereIn('sku', array_column($items, 'child')), 'prices', 'childs.prices', 'def._attributes.option.attribute'])
            ->withAvg('reviews', 'rate')
            ->withCount('reviews')
            ->where('is_visible', true)
            ->where('is_out_of_stock', false)
            ->whereIn('id', array_keys($items))
            ->get()->filter(fn($item) => $item->valid());

        $subTotal = 0;
        foreach ($products as $product){
            $impact = $this->calculateProductImpact($product, session("cart.$product->id.qty"));
            $product->total_quantity = session("cart.$product->id.qty");

            if ($impact > 0){
                $product->hasImpact = true;
                $product->discount = $impact;
                if ($product->isStandAloneProduct() || $product->isSimple()){
                    $unitPrice = $product->final_price;

                    $unitPrice = $product->applyFlashSale($unitPrice);

                    $unitAfterDiscount = $unitPrice - ($unitPrice * $impact / 100);

                    $price_with_quantity = $unitAfterDiscount * session("cart.$product->id.qty");

                    $subTotal+= $price_with_quantity;

                    $product->price_with_quantity = $price_with_quantity;
                }else{
                    $unitPrice = optional($product->childs->first())->childPrice(false);

                    $unitPrice = $product->applyFlashSale($unitPrice);

                    $unitAfterDiscount = $unitPrice - ($unitPrice * $impact / 100);

                    $price_with_quantity = $unitAfterDiscount * session("cart.$product->id.qty");

                    $subTotal+= $price_with_quantity;

                    $product->price_with_quantity = $price_with_quantity;
                }
            }else{
                $product->hasImpact = false;
                $product->discount = 0;
                if ($product->isStandAloneProduct() || $product->isSimple()){
                    $unitPrice = $product->final_price;

                    $unitPrice = $product->applyFlashSale($unitPrice);

                    $price_with_quantity = $unitPrice * session("cart.$product->id.qty");

                    $subTotal+= $price_with_quantity;

                    $product->price_with_quantity = $price_with_quantity;
                }else{
                    $unitPrice = optional($product->childs->first())->childPrice(false);

                    $unitPrice = $product->applyFlashSale($unitPrice);

                    $price_with_quantity = $unitPrice * session("cart.$product->id.qty");

                    $subTotal+= $price_with_quantity;

                    $product->price_with_quantity = $price_with_quantity;
                }
            }
        }


        $taxObj = Tax::query()->where('currency_id', active_currency()->id)->first();
        $tax = $taxObj->vat ?? 0;

        $cod_tax = 0;

//        if ($taxObj->cod_vat && $taxObj->cod_vat > 0){
//            $cod_tax = $taxObj->cod_vat;
//        }

        $tax = ($tax / 100) * $subTotal;
        $total = $tax + setting('shipping_value', 0) + $subTotal;
        $me = $request->user();
        $currency = Currency::query()->with('countries')->where('id', active_currency()->id)->first();
        $countries = $currency->countries;

        return view('frontend.pages.checkout', [
            'items'     => $products,
            'me'        => $me,
            'countries' => $countries,
            'cod_vat'   => sprintf('%s %s', isRtl() ? $cod_tax : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : $cod_tax),
            'subTotal'  => sprintf('%s %s', isRtl() ? $subTotal : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : $subTotal),
            'shipping'  => sprintf('%s %s', isRtl() ? setting('shipping_value', 0) : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : setting('shipping_value', 0)),
            'tax'       => sprintf('%s %s', isRtl() ? $tax : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : $tax),
            'total'     => sprintf('%s %s', isRtl() ? $total : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : $total),
            'total_with_cod' => sprintf('%s %s', isRtl() ? $total + $cod_tax : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : $total + $cod_tax),
        ]);
    }

    public function pay(Request $request)
    {
        $request->validate([
            'recaptcha' => ['bail', 'required', new GoogleRecaptchaVerification()],
            'country'   => ['required', Rule::exists('countries', 'name')],
            'city'      => ['required', 'string', 'min:2'],
            'address1'  => ['required', 'string', 'min:1'],
            'address2'  => ['nullable', 'string', 'min:1'],
            'phone'     => ['required', 'string'],
            'note'      => ['nullable', 'string', 'min:2'],
            'method'    => ['required', Rule::in(array_keys(country_payment_method()))]
        ]);

        try {
            DB::beginTransaction();

            $cartItems            = session('cart', []);
            $hasSessionCouponCode = session('cart.coupon.id') && session('cart.coupon.code');
            $hasRequestCouponCode = $request->filled('coupon');
            $coupon               = Coupon::query()
                ->with(['products', 'categories', 'marketer' => fn($q) => $q->where('is_approved', 1)])
                ->withCount('usages')
                ->with('usages', fn($query) => $query->where('user_id', $request->user()->id))
                ->where('id', session('cart.coupon.id'))
                ->lockForUpdate()
                ->first();

            if (empty($cartItems))
                return redirect()->route('shop')->with('error', __('frontend.please_add_products_to_cart_first'));

            if ($hasRequestCouponCode && (!$hasSessionCouponCode || !$coupon || !str($request->coupon)->lower()->exactly(strtolower($coupon?->code)))) {
                return redirect()->route('checkout')->with('error', __('frontend.please_add_valid_coupon_code'));
            }

            if ($hasRequestCouponCode && ($coupon->usages_count >= $coupon->usage_limit || $coupon->usages->count() > 0)) {
                return redirect()->route('checkout')->with('error', __('frontend.coupon_usage_limit_reached'));
            }

            $couponProducts   = $hasRequestCouponCode ? $coupon->products->pluck('id')->toArray() : [];

            $couponCategories = $hasRequestCouponCode ? $coupon->categories->pluck('id')->toArray() : [];

            $applyFlashSale   = $hasRequestCouponCode ? $coupon->apply_with_flash_sale : true;

            $products = Product::query()
                ->with(['childs' => fn($q) => $q->whereIn('sku', array_column($cartItems, 'child')), 'prices', 'childs.prices', 'def._attributes.option.attribute'])
                ->withAvg('reviews', 'rate')
                ->withCount('reviews')
                ->where('is_visible', true)
                ->where('is_out_of_stock', false)
                ->whereIn('id', array_keys($cartItems))
                ->get()->filter(fn($item) => $item->valid());

            $subTotal       = 0;

            $shippingAmount = setting('shipping_value', 0);

            $items          = [];

            $discountAmount = 0;
            foreach ($products as $product){
                $isCategoryEligible = $hasRequestCouponCode;
                $isProductEligible = $hasRequestCouponCode;

                if ($hasRequestCouponCode && !$coupon->include_all_categories){
                    $isCategoryEligible = in_array($product->category_id, $couponCategories);
                }

                if ($hasRequestCouponCode && !$coupon->include_all_products){
                    $isProductEligible = in_array($product->id, $couponProducts);
                }

                $quantity = session("cart.$product->id.qty");

                $order = $this->calculateProductPrice($product, $quantity, $applyFlashSale, $isProductEligible || $isCategoryEligible, $coupon);

                $subTotal+= $order['subtotal'];
                $discountAmount+= $order['discount'];
                $items    = array_merge($items, $order['items']);
            }

            $user = $request->user();

            $discount = 0;

            if ($request->user('vendor') && $request->user('vendor')->is_approved){
                $discount = setting('discount', 0);
            }

            $tax = Tax::query()->where('currency_id', active_currency()->id)->first();

            $cacheOnDeliveryTax = 0;

            /*
            if ($request->get('method') === PaymentMethod::CASH_ON_DELIVERY->value){
                if ($tax->cod_vat && $tax->cod_vat > 0){
                    $cacheOnDeliveryTax = $tax->cod_vat;
                }
            }
            */

            $totalTax = ($cacheOnDeliveryTax) + (($tax->vat / 100) * $subTotal);

            $order = Order::query()->create([
                'currency_id'      => active_currency()->id,
                'status'           => OrderStatus::PENDING->value,
                'orderable_type'   => get_class($user),
                'orderable_id'     => $user->id,
                'shipping'         => $request->only('country', 'city', 'address1', 'address2', 'phone', 'note', 'method'),
                'discount'         => $discount,
                'tax'              => $totalTax,
                'amount'           => $subTotal,
                'coupon'           => $hasRequestCouponCode ? implode(',', [sprintf('(%s %s)', round($discountAmount, 3), active_currency()->currency),$coupon->discount_type, $coupon->coupon_discount_amount, $coupon->code]) : null,
                'shipping_amount'  => $shippingAmount
            ]);


            foreach ($items as $index => $item){
                $order->items()->create($item);
            }

            $totalOrderAmount = $order->amount + $order->tax + $order->shipping_amount - $order->discount;

            if ($hasRequestCouponCode && $coupon){
                CouponUsage::query()->create([
                    'user_id'     => $user->id,
                    'coupon_id'   => $coupon->id,
                    'marketer_id' => $coupon->marketer_id,
                    'order_id'    => $order->id,
                    'coupon'      => json_encode($coupon->toArray()),
                    'commission_amount' => $coupon->marketer_id ? ($this->convertToEgp($subTotal, active_currency()->currency) * $coupon->marketer_commission) / 100 : 0
                ]);

                /*
                if ($coupon->marketer){
                    // take commission in egp
                    MarketerCommission::query()->create([
                        'coupon_id' => $coupon->id,
                        'order_id'  => $order->id,
                        'user_id'   => $user->id,
                        'marketer_id' => $coupon->marketer_id,
                        'commission' => ($this->convertToEgp($subTotal, active_currency()->currency) * $coupon->marketer_commission) / 100
                    ]);
                }
                */
            }

            $order->payment()->create([
                'amount' => $totalOrderAmount,
                'status' => PaymentStatus::PENDING,
                'payment_method' => $request->get('method')
            ]);

            if ($order->payment->payment_method === PaymentMethod::CASH_ON_DELIVERY->value){

                DB::commit();

                event(new NewOrder($order));

                session()->forget('cart');
                session()->forget('cart.coupon.id');
                session()->forget('cart.coupon.code');

                return redirect()->route('account')
                    ->with('success', __('frontend.success_operation'))
                    ->withFragment('nav-orders')
                    ->with('isOrder', true);
            }

            $gateway = PaymentGatewayFactory::create($order->currency->currency);

            $payment = optional($gateway)->process($order);

            if ($gateway && $payment){
                $order->payment->update(['payment_id' => $payment['orderId']]);

                if (!$payment['url'] || filter_var($payment['url'], FILTER_VALIDATE_URL) === false)
                    throw new Exception("no url created from gateway");

                DB::commit();

                session()->forget('cart');
                session()->forget('cart.coupon.id');
                session()->forget('cart.coupon.code');
                return redirect()->away($payment['url']);
            }

            throw new Exception("Invalid Payment Gateway");

        }catch (Exception $exception){
            DB::rollBack();

            Log::error('Failed to checkout');

            Log::error($exception->getMessage());

            return redirect()->back()->withInput()->with('error', __('frontend.failed_operation'));
        }
    }

    private function calculateProductPrice($product, $quantity, $applyFlashSale = false, $applyCoupon = false, $coupon = null): array
    {
        $impact = $this->calculateProductImpact($product, $quantity);

        $product->hasImpact = false;
        $product->discount = max($impact, 0);
        $impact = max(min($impact, 100), 0);

        $order = [
            'subtotal' => 0,
            'discount' => 0,
            'items'    => []
        ];

        $unitPrice = $product->isStandAloneProduct() || $product->isSimple()
            ? $product->final_price
            : optional($product->childs->first())->childPrice(false);

        $price = $unitPrice - ($unitPrice * $impact / 100);

        if ($applyFlashSale){
            $price = $product->applyFlashSale($price);
        }

        $finalPrice = $applyCoupon && $coupon ? $coupon->applyCoupon($price, $quantity) : $price;

        $totalQuantityPrice = $finalPrice * $quantity;

        $order['subtotal']+= $totalQuantityPrice;
        $order['discount']+= $finalPrice - $price;

        $order['items'][$product->id] = [
            'product_id'           => $product->id,
            'quantity'             => $quantity,
            'unit_price'           => $finalPrice,
        ];

        return $order;
    }


    private function calculateTotalAmount($subTotal, $tax, $taxType, $discount, $discountType, $shippingValue) :float|int
    {
        $tax = $this->calculateTotalTaxAmount($subTotal, $tax, $taxType);

        $discount = $this->calculateTotalDiscountAmount($subTotal, $discount, $discountType);

        return max($subTotal + $tax - $discount + $shippingValue, 0);
    }

    private function calculateTotalDiscountAmount($subTotal, $discount, $discountType) :float|int
    {
        $discount = $discountType === 'percentage' ? min(max($discount, 0), 100) : max($discount, 0);

        return $discountType === 'percentage' ? $subTotal * ($discount / 100) : $discount;
    }

    private function calculateTotalTaxAmount($subTotal, $tax, $taxType) :float|int
    {
        $tax = $taxType === 'percentage' ? min(max($tax, 0), 100) : max($tax, 0);

        return $taxType === 'percentage' ? $subTotal * ($tax / 100) : $tax;
    }

    private function convertToEgp($amount, $currency): float
    {
        $exchangeRate = CurrencyExchange::query()->where('code', $currency)->select('rate')->first()->rate;

        return $amount / $exchangeRate;
    }
}
