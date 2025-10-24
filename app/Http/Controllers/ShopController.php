<?php

namespace App\Http\Controllers;

use App\Events\NewReview;
use App\Http\Resources\ProductInfoResource;
use App\Http\Resources\ProductPricingInfoResource;
use App\Models\AttributeOption;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\CustomPrice;
use App\Models\Product;
use App\Models\Tax;
use App\Rules\GoogleRecaptchaVerification;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ShopController extends Controller
{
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
    public function index(Request $request) :View
    {

        $sort = [
          'name-asc'   => ['name', 'asc'],
          'name-desc'  => ['name', 'desc'],
          'time-asc'   => ['created_at', 'asc'],
          'time-desc'  => ['created_at', 'desc'],
        ];

        $priceSort = [
            'price-asc'   => ['price', 'asc'],
            'price-desc'  => ['price', 'desc'],
        ];

        $categories = Category::query()->with('subCategories')->whereNull('parent_id')->get();

        if ($request->query('category')){
            $searchInCategories = Category::query()
                ->where('id', $request->query('category'))
                ->orWhere('parent_id', $request->query('category'))
                ->pluck('id')->toArray();
        }

        $products = Product::query()
            ->when(!empty($searchInCategories), fn($query) => $query->whereIn('category_id', $searchInCategories))
            ->where(['is_visible' => true, 'parent_id'  => null])
            ->where(function ($query) use ($request, $priceSort){
                $query->withWhereHas('prices', function($query) use($request, $priceSort){
                    $query
                        ->where('currency_id', active_currency()->id)
                        ->when($request->filled('from') && is_numeric(request('from')), fn($q) => $query->where('price', '>=', request('from')))
                        ->when($request->filled('to') && is_numeric(request('to')), fn($q) => $query->where('price', '<', request('to')));
//                        ->when($request->filled('sort') && Str::startsWith(Str::lower(request('sort')), 'price'), fn($q) => $query->orderBy(...$priceSort[Str::lower(request('sort'))]));
                })
                    ->orWhereHas('childs.prices', function($query) use($request, $priceSort){
                    $query
                        ->where('currency_id', active_currency()->id)
                        ->when($request->filled('from') && is_numeric(request('from')), fn($q) => $query->where('price', '>=', request('from')))
                        ->when($request->filled('to') && is_numeric(request('to')), fn($q) => $query->where('price', '<', request('to')));
//                        ->when($request->filled('sort') && Str::startsWith(Str::lower(request('sort')), 'price'), fn($q) => $query->orderBy(...$priceSort[Str::lower(request('sort'))]));
                });
            })
           ->with([
                'childs.prices',
                'childs',
                'media' => fn ($q) => $q->where('custom_properties', 'like', '%"status":true%'),
                'childs.media' => fn ($q) => $q->where('custom_properties', 'like', '%"status":true%'),
                'tags'
            ])
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->query('q');
                $query->whereHas('tags', function ($tagQuery) use ($q) {
                    $tagQuery->where('name->ar', 'like', "%$q%")
                    ->orWhere('name->en', 'like', "%$q%");
                });
            })
            ->withAvg('reviews', 'rate')
            ->withCount('reviews')
            ->when($request->filled('sort') && isset($sort[Str::lower(request('sort'))]), fn($query) => $query->orderBy(...$sort[Str::lower(request('sort'))]), fn($query) => $query->latest())
            ->get()->filter(fn($item) => $item->valid());


        if ($request->filled('sort') && Str::startsWith(Str::lower(request('sort')), 'price')){
            $products = $products->sort(function ($a, $b) use($priceSort){
                return $priceSort[Str::lower(request('sort'))][1] === 'asc'
                    ? ($a->final_price > $b->final_price ? 1 : -1)
                    : ($a->final_price < $b->final_price ? 1 : -1);
            });
        }

        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $products = new LengthAwarePaginator(
            $products->forPage($currentPage, 9),
            $products->count(),
            9,
            $currentPage,
            ['path' => LengthAwarePaginator::resolveCurrentPath()]
        );

        return view('frontend.pages.shop', compact('categories', 'products'));
    }

    public function product($code) :View
    {
        $images = [];
        $product = Product::query()
            ->where(['is_visible' => true, 'parent_id'  => null, 'code' => $code])
            ->with([
                'variants',
                'def',
                'prices',
                'childs.prices',
                'childs',
                'comparisonTable' => fn ($q) => $q->where('locale', app()->getLocale()),
                'videos',
                'reviews' => fn ($q) => $q->where('status', 1)->latest(),
                'reviews.reviewer',
                'tags',
                'category',
                'media' => fn ($q) => $q->where('custom_properties', 'like', '%"status":true%'),
                'childs.media' => fn ($q) => $q->where('custom_properties', 'like', '%"status":true%')
            ])
            ->withAvg('reviews', 'rate')
            ->withCount('reviews')
            ->first();

        if (!$product || !$product->valid())
            abort(404);

        $images[] = $product->feature_image;
        foreach ($product->media as $media){
            $images[] = $media->getUrl();
        }
        $variants = [];
        $defaults = [];
        $defaultSku = null;
        if (!$product->isStandAloneProduct()){
            $defaultSku = $product->def->sku;
            foreach ($product->variants as $variant){
                $variants[$variant->pivot->attribute_id] = [
                    'name' => $variant->name,
                    'options' => [],
                    'isColor' => Str::contains(Str::lower($variant->name), 'color') || Str::contains(Str::lower($variant->name), 'لون')
                ];

                foreach ($product->childs as $child){
                    foreach ($child->attributes as $attribute){
                        if ($attribute->option->attribute_id === $variant->pivot->attribute_id){;
                            if (!in_array($attribute->option->id, array_column($variants[$variant->pivot->attribute_id]['options'], 'optionId'))){
                                $isDefault = $product->def->id === $child->id;
                                $variants[$variant->pivot->attribute_id]['options'][] = [
                                    'baseProductId' => $product->id,
                                    'subProductId' => $child->id,
                                    'attributeId' => $attribute->option->attribute_id,
                                    'optionId' => $attribute->option->id,
                                    'value' => $attribute->option->getTranslation('name', 'en'),
                                    'aliasName' => $attribute->option->name,
                                    'isDefault' => $isDefault
                                ];
                                if ($isDefault){
                                    $defaults['attr-'.$attribute->option->attribute_id] = $attribute->option->id;
                                }
                            }
                        }
                    }

                    foreach ($child->media as $media){
                        $images[] = $media->getUrl();
                    }
                }
            }
        }

        $relatedProducts = Product::query()
            ->where(['is_visible' => true, 'parent_id'  => null])
            ->with([
                'prices',
                'category',
                'media' => fn ($q) => $q->where('custom_properties', 'like', '%"status":true%'),
            ])
            ->withWhereHas('tags', fn($query) => $query->whereIn('tags.id', $product->tags->pluck('id')->toArray()))
            ->whereNot('id', $product->id)
            ->get()->filter(fn($item) => $item->valid());


        return  view('frontend.pages.product', compact('images', 'product', 'relatedProducts', 'variants', 'defaults', 'defaultSku'));
    }

    public function info($productCode) :JsonResponse
    {
        $product = Product::query()
            //->where('is_visible', 1)
            ->with(['variants','childs.attributes.option.attribute', 'def', 'def.media' => fn ($q) => $q->where('custom_properties', 'like', '%"status":true%'), 'media' => fn ($q) => $q->where('custom_properties', 'like', '%"status":true%')])
            ->withAvg('reviews', 'rate')
            ->withCount('reviews')
            ->where('code', $productCode)->first();

        return response()->json([
            'data' => optional($product)->valid() ? new ProductInfoResource($product) : null
        ], 200);
    }

    public function pricing($id, Request $request) :JsonResponse
    {
        $options = explode(',', $request->input('options', ''));

        $product = Product::query()
            //->where('is_visible', 1)
            ->with('variants')->find($id);


        if (empty($options) || !$product->valid())
            return response()->json(['data' => null], 200);

        $productVariants = $product->variants()->orderByDesc('id')->get()->pluck('id')->toArray();
        $format = implode('-', array_map(fn($attribute) => sprintf('attr_%s', $attribute), $productVariants));


        foreach ($options as $option){
            $attributeOption = AttributeOption::query()->find($option);
            if ($attributeOption){
                $format = str_replace('attr_' . $attributeOption->attribute_id, Str::slug($attributeOption->getTranslation('name', 'en')), $format);
            }
        }

        $sku = $product->id . '-' . $format;

        $matched = Product::query()->with(['media' => fn ($q) => $q->where('custom_properties', 'like', '%"status":true%')])->where('sku', $sku)->where('parent_id', $product->id);

        if (!$product->isSimple()){
            $matched->withWhereHas('prices', fn($q) => $q->where('currency_id', active_currency()->id));
        }

        $matched = $matched->first();

        return response()->json([
            'data' => $matched ? new ProductPricingInfoResource($matched) : null
        ], 200);
    }

    public function pricingWithQuantity($id, Request $request) :JsonResponse
    {
        $options = explode(',', $request->input('options', ''));

        $quantity = $request->input('quantity', 1);
        $quantity = is_numeric($quantity) && $quantity > 0 ? $quantity : 1;

        $product = Product::query()->with('variants')->find($id);

        if (empty($options) || !$product->valid())
            return response()->json(['isValid' => false], 200);

        $impact = $this->calculateProductImpact($product, $quantity);

        $hasFlashSale = $product->isFlashSaleActive();
        $flashSaleAmount = $product->flash_sale_amount;

        if ($product->isSimple()){
            $oldPrice  = $product->final_price;

            $price = $hasFlashSale ? $product->final_price_after_sale : $oldPrice;

        }else{
            $productVariants = $product->variants()->orderByDesc('id')->get()->pluck('id')->toArray();

            $format = implode('-', array_map(fn($attribute) => sprintf('attr_%s', $attribute), $productVariants));

            foreach ($options as $option){
                $attributeOption = AttributeOption::query()->find($option);
                if ($attributeOption){
                    $format = str_replace('attr_' . $attributeOption->attribute_id, Str::slug($attributeOption->getTranslation('name', 'en')), $format);
                }
            }

            $sku = $product->id . '-' . $format;

            $matched = Product::query()->where('sku', $sku)->where('parent_id', $product->id);

            $matched->withWhereHas('prices', fn($q) => $q->where('currency_id', active_currency()->id));

            $matched = $matched->first();

            if (!$matched)
                return response()->json(['isValid' => false, 'sku' => $sku], 200);

            $oldPrice = $matched->prices->first()->price;

            $price = $product->applyFlashSale($oldPrice);
        }

        $oldPrice = $oldPrice - ($oldPrice * $impact/100);
        $price = $price - ($price * $impact/100);

        $oldPriceWithCurrency = sprintf('%s %s', isRtl() ? $oldPrice : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : $oldPrice);
        $priceWithCurrency = sprintf('%s %s', isRtl() ? $price : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : $price);

        return response()->json([
            'isValid'    => true,
            'sku'        => $sku ?? null,
            'old_price'  => $oldPriceWithCurrency,
            'price'      => $priceWithCurrency,
            'has_sale'   => $hasFlashSale,
            'sale_amount'=> $flashSaleAmount,
            'has_impact' => $impact > 0,
            'discount'   => $impact
        ], 200);
    }

    public function changeQuantity($id, Request $request) :JsonResponse
    {
        if ($request->boolean('no-coupon')){
            session()->forget('cart.coupon.id');
            session()->forget('cart.coupon.code');
        }

        $baseProduct = Product::query()->where('id', $id)->first();

        if (session()->has("cart.$id") && request()->filled('quantity') && $baseProduct && $baseProduct->valid()){
            $item = session("cart.$id");
            $item['qty'] = request('quantity');
            session()->forget("cart.$id");
            session()->put("cart.$id", $item);

            $impact = $this->calculateProductImpact($baseProduct, request('quantity'));
            $items = session('cart', []);

            $products = Product::query()
                ->with(['childs' => fn($q) => $q->whereIn('sku', array_column($items, 'child')), 'prices', 'childs.prices', 'def._attributes.option.attribute'])
                ->withAvg('reviews', 'rate')
                ->withCount('reviews')
                ->where('is_visible', true)
                ->whereIn('id', array_keys($items))
                ->get()->filter(fn($item) => $item->valid());

            $subTotal = 0;
            foreach ($products as $product){
                if ($product->id === $baseProduct->id && $impact > 0){

                    if ($product->isStandAloneProduct() || $product->isSimple()){
                        $unitPrice = $product->applyFlashSale($product->final_price);
                        $unitAfterDiscount = $unitPrice - ($unitPrice * $impact / 100);
                        $subTotal+= $unitAfterDiscount * session('cart')[$product->id]['qty'];
                    }else{
                        $unitPrice = optional($product->childs->first())->childPrice(false);
                        $unitPrice = $product->applyFlashSale($unitPrice);
                        $unitAfterDiscount = $unitPrice - ($unitPrice * $impact / 100);
                        $subTotal+= $unitAfterDiscount * session('cart')[$product->id]['qty'];
                    }
                }else{
                    if ($product->isStandAloneProduct() || $product->isSimple()){
                        $unitPrice = $product->final_price;
                        $price = $product->applyFlashSale($unitPrice);
                        $subTotal+= $price * session('cart')[$product->id]['qty'];
                    }else{
                        $unitPrice = optional($product->childs->first())->childPrice(false);
                        $price = $product->applyFlashSale($unitPrice);

                        $subTotal+= $price * session('cart')[$product->id]['qty'];
                    }
                }

            }

            $taxObj = Tax::query()->where('currency_id', active_currency()->id)->first();
            $tax = ($taxObj->vat / 100) * $subTotal;

            $cod_tax = 0;
//            if ($taxObj->cod_vat && $taxObj->cod_vat > 0){
//                $cod_tax = $taxObj->cod_vat;
//            }

            $total = $tax + setting('shipping_value', 0) + $subTotal;
            $cod_msg = sprintf('%s %s', isRtl() ? $cod_tax : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : $cod_tax);

            return response()->json([
                'isValid'  => true,
                'has_impact' => $impact > 0,
                'discount' => $impact,
                'cod_vat'  => $cod_tax > 0 ? __('frontend.cod_more_taxes', ['amount' => $cod_msg]) : '',
                'subTotal' => sprintf('%s %s', isRtl() ? $subTotal : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : $subTotal),
                'shipping' => (int) $subTotal === 0 ? 0 : sprintf('%s %s', isRtl() ? setting('shipping_value', 0) : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : setting('shipping_value', 0)),
                'tax'      => (int) $subTotal === 0 ? 0 : sprintf('%s %s', isRtl() ? $tax : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : $tax),
                'total'    => (int) $subTotal === 0 ? 0 : sprintf('%s %s', isRtl() ? $total : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : $total),
            ], 200);

        }else{
            return response()->json(['isValid' => false], 200);
        }
    }
    public function review(Request $request, $code)
    {
        $product = Product::query()->where('code', $code)->firstOrFail();
        try {
            $validator = Validator::make($request->all(), [
                'recaptcha_token' => ['bail', 'required', new GoogleRecaptchaVerification()],
                'name'    => ['required', 'string', 'min:1'],
                'email'   => ['required', 'email:rfc,dns'],
                'comment' => ['required', 'string', 'min:2'],
                'rate'    => ['required', 'numeric', 'min:1', 'max:5']
            ],[],[
                'name' => __('validation.attributes.your_name')
            ]);

            if ($validator->fails())
                return back()->withInput()->withErrors($validator->errors())->with('error', __('frontend.failed_operation'));


            $review = $product->reviews()->create([
                ...$validator->validated(),
                'reviewer_type' => $request->user() ? get_class($request->user()) : null,
                'reviewer_id'   => $request->user() ? $request->user()->id : null,
                'status' => false
            ]);

            if ($review){
                event(new NewReview($review));
                return back()->with('success', __('frontend.success_operation'));
            }
        }catch (Exception $exception){
            Log::error("Failed To Make Review");
            Log::error($exception->getMessage());
        }
        return back()->withInput()->with('error', __('frontend.failed_operation'));
    }

    public function cart() :View|RedirectResponse
    {
        $items = session('cart', []);

        // if (empty($items))
        //     return redirect()->route('shop')->with('error', __('frontend.please_add_products_to_cart_first'));

        $products = Product::query()
            ->with(['childs' => fn($q) => $q->whereIn('sku', array_column($items, 'child')), 'prices', 'childs.prices', 'def._attributes.option.attribute'])
            ->withAvg('reviews', 'rate')
            ->withCount('reviews')
            ->where('is_visible', true)
            ->whereIn('id', array_keys($items))
            ->get()->filter(fn($item) => $item->valid());

        $subTotal = 0;
        foreach ($products as $product){
            $impact = $this->calculateProductImpact($product, session("cart.$product->id.qty"));
            if ($impact > 0){
                $product->hasImpact = true;
                $product->discount = $impact;
                if ($product->isStandAloneProduct() || $product->isSimple()){
                    $unitPrice = $product->final_price;

                    $unitPrice = $product->applyFlashSale($unitPrice);

                    $unitAfterDiscount = $unitPrice - ($unitPrice * $impact / 100);

                    $subTotal+= $unitAfterDiscount * session("cart.$product->id.qty");
                }else{
                    $unitPrice = optional($product->childs->first())->childPrice(false);

                    $unitPrice = $product->applyFlashSale($unitPrice);

                    $unitAfterDiscount = $unitPrice - ($unitPrice * $impact / 100);

                    $subTotal+= $unitAfterDiscount * session("cart.$product->id.qty");
                }
            }else{
                $product->hasImpact = false;
                $product->discount = 0;
                if ($product->isStandAloneProduct() || $product->isSimple()){
                    $unitPrice = $product->final_price;
                    $unitPrice = $product->applyFlashSale($unitPrice);
                    $subTotal+= $unitPrice * session("cart.$product->id.qty");
                }else{
                    $unitPrice = optional($product->childs->first())->childPrice(false);
                    $unitPrice = $product->applyFlashSale($unitPrice);
                    $subTotal+= $unitPrice  * session("cart.$product->id.qty");
                }
            }
        }

        $taxObj = Tax::query()->where('currency_id', active_currency()->id)->first();

        $tax = ($taxObj->vat / 100) * $subTotal;

        $total = $tax + setting('shipping_value', 0) + $subTotal;

        $cod_tax = 0;
//        if ($taxObj->cod_vat && $taxObj->cod_vat > 0){
//            $cod_tax = $taxObj->cod_vat;
//        }

        $cod_msg = sprintf('%s %s', isRtl() ? $cod_tax : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : $cod_tax);
        return view('frontend.pages.cart', [
            'items' => $products,
            'cod_vat'  => $cod_tax > 0 ? __('frontend.cod_more_taxes', ['amount' => $cod_msg]) : '',
            'subTotal' => sprintf('%s %s', isRtl() ? $subTotal : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : $subTotal),
            'shipping' => sprintf('%s %s', isRtl() ? setting('shipping_value', 0) : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : setting('shipping_value', 0)),
            'tax'      => sprintf('%s %s', isRtl() ? $tax : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : $tax),
            'total'    => sprintf('%s %s', isRtl() ? $total : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : $total),
            ]);
    }

    public function wishlist() :View
    {
        $items = $this->get('wishlist');

        return view('frontend.pages.wishlist', compact('items'));
    }

    public function addToCart($product) 
    {
        $status = $this->add('cart', $product);
        
        // Check if this is an AJAX request
        if (request()->ajax() || request()->wantsJson()) {
            if (!$status) {
                return response()->json([
                    'success' => false,
                    'message' => __('frontend.failed_operation')
                ]);
            }
            
            return response()->json([
                'success' => true,
                'message' => __('frontend.success_operation'),
                'cartCount' => $this->getCartCount() 
            ]);
        }
        
        // Fallback for non-AJAX requests
        if (!$status)
            return redirect()->to('/')->with('error', __('frontend.failed_operation'));

        if (parse_url(session()->previousUrl(), PHP_URL_HOST) === parse_url(url('/'), PHP_URL_HOST))
            return redirect()->back()->with('success', __('frontend.success_operation'));

        return redirect()->to('/')->with('success', __('frontend.success_operation'));
    }

    // Optional: Method to get cart count
    private function getCartCount()
    {
        return session()->has('cart') ? count(session('cart')) : 0;
    }



    public function removeFromCart($product) :RedirectResponse
    {
        if ($product === 'all')
            session()->forget('cart');
        else
            $this->remove('cart', $product);

        if (parse_url(session()->previousUrl(), PHP_URL_HOST) === parse_url(url('/'), PHP_URL_HOST))
            return redirect()->back()->with('success', __('frontend.success_operation'));

        return redirect()->to('/')->with('success', __('frontend.success_operation'));
    }

    public function removeFromWishlist($product) :RedirectResponse
    {
        $this->remove('wishlist', $product);

        if (parse_url(session()->previousUrl(), PHP_URL_HOST) === parse_url(url('/'), PHP_URL_HOST))
            return redirect()->back()->with('success', __('frontend.success_operation'));

        return redirect()->to('/')->with('success', __('frontend.success_operation'));
    }

    public function addToWishlist($product) :RedirectResponse
    {
        $status = $this->add('wishlist', $product);

        if (!$status)
            return redirect()->to('/')->with('error', __('frontend.failed_operation'));

        if (parse_url(session()->previousUrl(), PHP_URL_HOST) === parse_url(url('/'), PHP_URL_HOST))
            return redirect()->back()->with('success', __('frontend.success_operation'));

        return redirect()->to('/')->with('success', __('frontend.success_operation'));
    }

    public function cancelCoupon() :JsonResponse
    {
        session()->forget('cart.coupon.id');
        session()->forget('cart.coupon.code');

        $items = session('cart', []);

        $products = Product::query()
            ->with(['childs' => fn($q) => $q->whereIn('sku', array_column($items, 'child')), 'prices', 'childs.prices', 'def._attributes.option.attribute'])
            ->withAvg('reviews', 'rate')
            ->withCount('reviews')
            ->where('is_visible', true)
            ->whereIn('id', array_keys($items))
            ->get()->filter(fn($item) => $item->valid());

        if ($products->count() === 0){
            return response()->json([
                'is_valid' => false,
                'error'    => __('frontend.invalid_cart')
            ]);
        }

        $subTotal = 0;

        $prices = [];
        foreach ($products as $product){

            $quantity = session("cart.$product->id.qty");

            $price = $this->calculateProductPrice($product, $quantity, true);

            $subTotal+= $price;

            $prices[$product->id] = [
                'price' => money_with_currency($price),
                'name' => $product->name,
            ];
        }

        $tax = Tax::query()->where('currency_id', active_currency()->id)->first();

        $totalTax = ($tax->vat / 100) * $subTotal;

        $total = $totalTax + setting('shipping_value', 0) + $subTotal;

        return response()->json([
            'is_valid'      => true,
            'subTotal'      => money_with_currency($subTotal),
            'tax'           => money_with_currency($totalTax),
            'total'         => money_with_currency($total),
            'prices'        => $prices,
        ]);

    }

    public function applyCoupon(Request $request) :JsonResponse
    {
        $coupon = Coupon::query()
            ->where('code', $request->coupon)
            ->where('is_active', true)
            ->where('expires_at', '>', now()->toDateTimeString())
            ->with('products', 'categories')
            ->with('usages', fn($query) => $query->where('user_id', $request->user()?->id) ?? '')
            ->withCount('usages')
            ->first();

        if (!$coupon || $coupon->usages_count >= $coupon->usage_limit || $coupon->usages->count() > 0)
            return response()->json([
                'is_valid' => false,
                'error'    => __('frontend.invalid_coupon')
            ]);


        $items = session('cart', []);

        $products = Product::query()
            ->with(['childs' => fn($q) => $q->whereIn('sku', array_column($items, 'child')), 'prices', 'childs.prices', 'def._attributes.option.attribute'])
            ->withAvg('reviews', 'rate')
            ->withCount('reviews')
            ->where('is_visible', true)
            ->whereIn('id', array_keys($items))
            ->get()->filter(fn($item) => $item->valid());

        if ($products->count() === 0){
            session()->forget('cart.coupon.id');
            session()->forget('cart.coupon.code');

            return response()->json([
                'is_valid' => false,
                'error'    => __('frontend.invalid_cart')
            ]);
        }


        $subTotalBeforeApplyCoupon = 0;

        $subTotalAfterApplyCoupon = 0;

        $couponProducts = $coupon->products->pluck('id')->toArray();

        $couponCategories = $coupon->categories->pluck('id')->toArray();

        $prices = [];
        foreach ($products as $product){
            $isCategoryEligible = true;
            $isProductEligible = true;

            if (!$coupon->include_all_categories){
                $isCategoryEligible = in_array($product->category_id, $couponCategories);
            }

            if (!$coupon->include_all_products){
                $isProductEligible = in_array($product->id, $couponProducts);
            }

            $quantity = session("cart.$product->id.qty");

            $price = $this->calculateProductPrice($product, $quantity, $coupon->apply_with_flash_sale);

            $subTotalBeforeApplyCoupon+= $price;

            $subTotalAfterApplyCoupon+= ($isProductEligible || $isCategoryEligible) ? $coupon->applyCoupon($price, $quantity) : $price;

            $prices[$product->id] = [
                'price' => money_with_currency($price),
                'name' => $product->name,
            ];
        }

        $currentTax = Tax::query()->where('currency_id', active_currency()->id)->first();

        $oldTax = ($currentTax->vat / 100) * $subTotalBeforeApplyCoupon;
        $newTax = ($currentTax->vat / 100) * $subTotalAfterApplyCoupon;

        $total = $newTax + setting('shipping_value', 0) + $subTotalAfterApplyCoupon;

        session()->put('cart.coupon.id'  , $coupon->id);
        session()->put('cart.coupon.code', $coupon->code);

        return response()->json([
            'is_valid'           => true,
            'code'               => $coupon->code,
            'new_subtotal'       => money_with_currency($subTotalAfterApplyCoupon),
            'old_subtotal'       => money_with_currency($subTotalBeforeApplyCoupon),
            'old_tax'            => money_with_currency($oldTax),
            'new_tax'            => money_with_currency($newTax),
            'total'              => money_with_currency($total),
            'total_discount'     => money_with_currency($subTotalBeforeApplyCoupon - $subTotalAfterApplyCoupon),
            'discount'           => $coupon->coupon_discount_amount,
            'discount_type'      => $coupon->discount_type,
            'prices'             => $prices,
        ]);
    }


    private function calculateProductPrice($product, $quantity, $applyFlashSale = false): float
    {
        $impact = $this->calculateProductImpact($product, $quantity);

        $product->hasImpact = false;
        $product->discount = max($impact, 0);
        $impact = max(min($impact, 100), 0);

        if ($product->isStandAloneProduct() || $product->isSimple()){
            $unitPrice = $product->final_price;

            if ($applyFlashSale){
                $unitPrice = $product->applyFlashSale($unitPrice);
            }

            $price = $unitPrice - ($unitPrice * $impact / 100);
        }else{
            $unitPrice = optional($product->childs->first())->childPrice(false);

            if ($applyFlashSale){
                $unitPrice = $product->applyFlashSale($unitPrice);
            }

            $price = $unitPrice - ($unitPrice * $impact / 100);
        }

        return $price * $quantity;
    }
    private function addToSession($key, $value, $itemDetails = []) :void
    {
        if (session()->has($key)){
            $items = session()->get($key);
            $items[$value] = $itemDetails;
        }else{
            $items = [];
            $items[$value] = $itemDetails;
        }

        session()->put($key, $items);
    }

    private function removeFromSession($key, $value) :void
    {
        if (session()->has($key)){
            $items = session()->get($key);
            if (($index = array_search($value, array_keys($items))) !== false){
                unset($items[array_keys($items)[$index]]);
            }
            session()->put($key, $items);
        }

    }

    private function add($key, $code) :bool
    {
        $product = Product::query()->where([
            'is_visible' => true,
            'code'       => $code,
        ])->with('childs', 'prices', 'childs.prices')->first();

        if ($product->is_out_of_stock){
            session()->flash('error', __('frontend.product_is_out_of_stock'));
        }

        if(!$product || $product->is_out_of_stock)
            return false;

        if (!$product->valid())
            return false;

        $item = [];
        if ($key === 'cart'){
            $sku = request('sku');
            if (!request()->filled('sku') || Product::query()->where('sku', request('sku'))->where('parent_id', $product->id)->doesntExist()){
                if (!$product->isStandAloneProduct()){
                    $sku = optional($product->def)->sku;
                }
            }

            $item = [
                'base'  => $product->id,
                'child' => $sku,
                'qty'   => request('qty', 1),
            ];
        }


        $this->addToSession($key, $product->id, $item);

       return  true;
    }

    private function remove($key, $code) :bool
    {
        $product = Product::query()->where('code', $code)->firstOrFail();

        $this->removeFromSession($key, $product->id);

        return  true;
    }

    private function get($key) :Collection
    {
        return Product::query()
            ->with(['childs', 'prices', 'childs.prices', 'def._attributes.option.attribute'])
            ->withAvg('reviews', 'rate')
            ->withCount('reviews')
            ->where('is_visible', true)
            ->whereIn('id', array_keys(session($key, [])))
            ->get()->filter(fn($item) => $item->valid());
    }

}
