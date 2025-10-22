<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductSetupRequest;
use App\Models\Attribute;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Core\Country;
use App\Models\Core\Language;
use App\Models\Tag;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;

class ProductSetupController extends Controller
{
    public function __construct(private ProductService $productService)
    {
        $this->middleware('ableTo:create_product')->only('create', 'store');
    }

    public function create()
    {
        $brands     = Brand::query()->pluck('name', 'id');
        $categories = Category::query()->whereNull('parent_id')->with('subCategories')->get();
        $tags       = Tag::query()->pluck('name', 'id');
        $countries  = Country::query()->with('currencies', fn($q) => $q->where('is_active', 1))->where('is_active', 1)->get();
        $attributes = Attribute::query()->pluck('name', 'id');
        $languages  = Language::query()->whereIsActive(1)->get();

        return view('backend.product.setup-product',
            compact('brands', 'categories', 'tags', 'attributes', 'countries', 'languages'));
    }

    public function store(ProductSetupRequest $productSetupRequest) :RedirectResponse
    {
        $resource = $this->productService->setup($productSetupRequest);


        return $resource['status']
            ? redirect()->route('products.show', $resource['product']->id)->with('success_message', __('backend.success_operation'))
            : redirect()->route('products.index')->with('error_message', __('backend.failed_operation'));
    }
}
