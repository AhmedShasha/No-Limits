<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\AddProductVariantRequest;
use App\Http\Requests\Product\ProductBaseRequest;
use App\Http\Requests\Product\ProductComparisonTableRequest;
use App\Http\Requests\Product\ProductDescriptionRequest;
use App\Http\Requests\Product\ProductMetaRequest;
use App\Http\Requests\Product\ProductMultiPricingRequest;
use App\Http\Requests\Product\ProductPricingRequest;
use App\Http\Requests\Product\ProductTaxesRequest;
use App\Http\Requests\Product\ProductVariantsRequest;
use App\Http\Requests\Product\ProductVideoRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\CategoryService;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{

    public function __construct(private readonly ProductService $productService)
    {
        $this->middleware('ableTo:read_product')->only('index', 'show', 'trash');
        $this->middleware('ableTo:create_product')->only('addProductVariant');
        $this->middleware('ableTo:update_product')
            ->only('updateBase', 'updateDescription',
                'updateMeta', 'updatePrice', 'updateTax', 'updateVideos',
                'updateCustomPrice', 'updateComparisonTable', 'updateProductVariant');
        $this->middleware('ableTo:delete_product')->only('destroy', 'deleteBulk');
        $this->middleware('ableTo:restore_product')->only('restore', 'restoreBulk');
        $this->middleware('ableTo:force_delete_product')->only('forceDelete', 'forceDeleteBulk');
    }

    private function tabs($with_multiple_price = false, $withVariants) :array
    {
        $tabs = [
            'base',
            'description',
            //'meta',
            'variants' => 'variant_products',
            'hasMultiple' => 'pricing',
            'custom_pricing',
           // 'videos',
            'images',
            'comparison_table',
            'reviews',
            //'taxes',
            //'orders',
            //'product_promotions',
            //'discount_promotions'
        ];

        if ($with_multiple_price)
            unset($tabs['hasMultiple']);

        if (!$withVariants)
            unset($tabs['variants']);


        return array_values($tabs);

    }

    public function index(Request $request) :View
    {
        $products = $this->productService->all($request);

        $categories = Category::query()->whereNotNull('parent_id')->get();

        return view('backend.product.index', compact('products', 'categories'));
    }
    public function trash() :View
    {
        $products = $this->productService->trash();

        return view('backend.product.trash', compact('products'));
    }

    public function info(Request $request)
    {
        if ($request->ajax()){
            $product = Product::query()->with('prices', 'prices.currency')->find($request->productId);
            if ($product){
                $products = Product::query()->withoutTrashed()->with('attributes', 'attributes.option', 'attributes.option.attribute')->whereNotNull('parent_id')
                    ->where('parent_id', $product->id)->get();

                return response()->json([
                    'items'     => $products,
                    'is_simple' => $product->isSimple(),
                    'prices'    => $product->prices,
                ], 200);
            }
            return response()->json([ 'message' => 'notfound'], 404);
        }
        abort(404);
    }
    public function infoPrices(Request $request)
    {
        if ($request->ajax()){
            $product = Product::query()->with(['prices', 'prices.currency' => fn($q) => $q->where('is_active', 1)])->find($request->productId);
            if ($product){
                return response()->json([
                    'prices'    => $product->prices,
                ], 200);
            }
            return response()->json(['message' => 'notfound'], 404);
        }
        abort(404);
    }
    public function show(Product $product) :View
    {
        $data = $this->productService->show($product);

        $variants = !($product->variants()->count() === 1 && $product->variants()->first()->is_configurable && with_no_attribute($product->variants()->first()));


        $data['tabs'] = $this->tabs($product->hasMultiplePricing(), $variants);

        return view('backend.product.show', $data);
    }
    public function addProductVariant(AddProductVariantRequest $addProductVariantRequest, Product $product) :RedirectResponse
    {
        return $this->productService->addNewVariant($addProductVariantRequest, $product)
            ? redirect()->route('products.show', ['product' => $product->id, 'tab' => 'variant_products'])->with('success_message', __('backend.success_operation'))
            : redirect()->route('products.show', ['product' => $product->id, 'tab' => 'variant_products'])->with('error_message', __('backend.failed_operation'));
    }
    public function updateBase(ProductBaseRequest $productBaseRequest, Product $product) :RedirectResponse
    {
        return $this->productService->updateBaseInformation($productBaseRequest, $product)
            ? redirect()->route('products.show', ['product' => $product->id, 'tab' => 'base'])->with('success_message', __('backend.success_operation'))
            : redirect()->route('products.show', ['product' => $product->id, 'tab' => 'base'])->with('error_message', __('backend.failed_operation'));
    }
    public function updateDescription(ProductDescriptionRequest $productDescriptionRequest, Product $product) :RedirectResponse
    {
        return $this->productService->updateDescriptionInformation($productDescriptionRequest, $product)
            ? redirect()->route('products.show', ['product' => $product->id, 'tab' => 'description'])->with('success_message', __('backend.success_operation'))
            : redirect()->route('products.show', ['product' => $product->id, 'tab' => 'description'])->with('error_message', __('backend.failed_operation'));
    }
    public function updateMeta(ProductMetaRequest $productMetaRequest, Product $product) :RedirectResponse
    {
        return $this->productService->updateMetaInformation($productMetaRequest, $product)
            ? redirect()->route('products.show', ['product' => $product->id, 'tab' => 'meta'])->with('success_message', __('backend.success_operation'))
            : redirect()->route('products.show', ['product' => $product->id, 'tab' => 'meta'])->with('error_message', __('backend.failed_operation'));
    }
   public function updatePrice(ProductPricingRequest $productPricingRequest, Product $product) :RedirectResponse
    {
        return $this->productService->updatePriceInformation($productPricingRequest, $product)
            ? redirect()->route('products.show', ['product' => $product->id, 'tab' => 'pricing'])->with('success_message', __('backend.success_operation'))
            : redirect()->route('products.show', ['product' => $product->id, 'tab' => 'pricing'])->with('error_message', __('backend.failed_operation'));
    }

    public function updateTax(ProductTaxesRequest $productTaxesRequest, Product $product) :RedirectResponse
    {
        return $this->productService->updateTaxInformation($productTaxesRequest, $product)
            ? redirect()->route('products.show', ['product' => $product->id, 'tab' => 'taxes'])->with('success_message', __('backend.success_operation'))
            : redirect()->route('products.show', ['product' => $product->id, 'tab' => 'taxes'])->with('error_message', __('backend.failed_operation'));
    }

    public function updateVideos(ProductVideoRequest $productVideoRequest, Product $product) :RedirectResponse
    {
        return $this->productService->updateVideos($productVideoRequest, $product)
            ? redirect()->route('products.show', ['product' => $product->id, 'tab' => 'videos'])->with('success_message', __('backend.success_operation'))
            : redirect()->route('products.show', ['product' => $product->id, 'tab' => 'videos'])->with('error_message', __('backend.failed_operation'));
    }


    public function updateCustomPrice(ProductMultiPricingRequest $productMultiPricingRequest, Product $product) :RedirectResponse
    {
        return $this->productService->updateCustomPriceInformation($productMultiPricingRequest, $product)
            ? redirect()->route('products.show', ['product' => $product->id, 'tab' => 'custom_pricing'])->with('success_message', __('backend.success_operation'))
            : redirect()->route('products.show', ['product' => $product->id, 'tab' => 'custom_pricing'])->with('error_message', __('backend.failed_operation'));
    }
    public function updateComparisonTable(ProductComparisonTableRequest $productComparisonTableRequest, Product $product) :RedirectResponse
    {
        return $this->productService->updateComparisonTableInformation($productComparisonTableRequest, $product)
            ? redirect()->route('products.show', ['product' => $product->id, 'tab' => 'comparison_table'])->with('success_message', __('backend.success_operation'))
            : redirect()->route('products.show', ['product' => $product->id, 'tab' => 'comparison_table'])->with('error_message', __('backend.failed_operation'));
    }

    public function updateProductVariant(ProductVariantsRequest $productVariantsRequest, Product $product) :RedirectResponse
    {
        return $this->productService->updateProductVariantInformation($productVariantsRequest, $product)
            ? redirect()->route('products.show', ['product' => $product->parent_id, 'tab' => 'variant_products'])->with('success_message', __('backend.success_operation'))
            : redirect()->route('products.show', ['product' => $product->parent_id, 'tab' => 'variant_products'])->with('error_message', __('backend.failed_operation'));
    }


    public function destroy(Product $product) :RedirectResponse
    {
        return $this->productService->delete($product)
            ? redirect()->route('products.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('products.index')->with('error_message', __('backend.failed_operation'));
    }

    public function deleteProductVariant(Product $product) :RedirectResponse
    {
        return $this->productService->forceDeleteProductVariant($product)
            ? redirect()->route('products.show', ['product' => $product->parent_id])->with('success_message', __('backend.success_operation'))
            : redirect()->route('products.show', ['product' => $product->parent_id])->with('error_message', __('backend.failed_operation'));
    }
    public function forceDelete($id) :RedirectResponse
    {
        return $this->productService->forceDelete($id)
            ? redirect()->route('products.trash')->with('success_message', __('backend.success_operation'))
            : redirect()->route('products.trash')->with('error_message', __('backend.failed_operation'));
    }
    public function restore($id) :RedirectResponse
    {
        return $this->productService->restore($id)
            ? redirect()->route('products.trash')->with('success_message', __('backend.success_operation'))
            : redirect()->route('products.trash')->with('error_message', __('backend.failed_operation'));
    }
    public function deleteBulk(Request $request) :RedirectResponse
    {
        $ids = explode(',', $request->input('deletedIds'));
        return $this->productService->deleteBulk($ids)
            ? redirect()->route('products.index')->with('success_message', __('backend.success_operation'))
            : redirect()->route('products.index')->with('error_message', __('backend.failed_operation'));
    }
    public function forceDeleteBulk(Request $request) :RedirectResponse
    {
        $ids = explode(',', $request->input('deletedIds'));
        return $this->productService->forceDeleteBulk($ids)
            ? redirect()->route('products.trash')->with('success_message', __('backend.success_operation'))
            : redirect()->route('products.trash')->with('error_message', __('backend.failed_operation'));
    }
    public function restoreBulk(Request $request) : RedirectResponse
    {
        $ids = explode(',', $request->input('restoredIds'));
        return $this->productService->restoreBulk($ids)
            ? redirect()->route('products.trash')->with('success_message', __('backend.success_operation'))
            : redirect()->route('products.trash')->with('error_message', __('backend.failed_operation'));
    }


}
