<?php

namespace App\Http\Controllers;

use App\Events\NewContactUsMessage;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Core\Currency;
use App\Models\Message;
use App\Models\Product;
use App\Rules\GoogleRecaptchaVerification;
use App\Services\FlashSaleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class PageController extends Controller
{
    public function index(FlashSaleService $flashSaleService): View
    {
        $slider = Media::query()->where('collection_name', 'slider')
            ->where('custom_properties', 'like', '%"status":true%')
            ->orderBy('order_column')->get();

        $categories = Category::query()->with('media')->whereNull('parent_id')->get();

        $products = Product::query()->where([
            'is_best'    => false,
            'is_visible' => true,
            'parent_id'  => null,
        ])->with('childs', 'prices', 'childs.prices')
            ->withAvg('reviews', 'rate')
            ->withCount('reviews')
            ->latest()->get()->filter(fn($item) => $item->valid())->take(16)->chunk(8);

        $soldProducts = Product::query()->where([
            'is_best'    => true,
            'is_visible' => true,
            'parent_id'  => null,
        ])->with('childs', 'prices', 'childs.prices')
            ->withAvg('reviews', 'rate')
            ->withCount('reviews')
            ->latest()->get()
            ->filter(fn($item) => $item->valid())->take(8);

        $sale = $flashSaleService->activeFlashSale(true);

        return view('frontend.pages.home', compact('slider', 'categories', 'products', 'soldProducts', 'sale'));
    }

    public function search($query = null): JsonResponse
    {
        if (empty($query))
            return response()->json(['items' => []], 200);

        $products = Product::query()
            ->with(['childs', 'prices', 'childs.prices'])
            ->withAvg('reviews', 'rate')
            ->withCount('reviews')
            ->where('is_visible', true)
            ->whereNull('parent_id')
            ->where(function ($query2) use ($query) {
                $query2->whereRaw("JSON_EXTRACT(name, '$.en') like ?", ["%$query%"])
                    ->orWhereRaw("JSON_EXTRACT(name, '$.ar') like ?", ["%$query%"])
                    ->orWhereRaw("JSON_EXTRACT(description, '$.en') like ?", ["%$query%"])
                    ->orWhereRaw("JSON_EXTRACT(description, '$.ar') like ?", ["%$query%"])
                    ->orWhere('code', $query)
                    ->orWhere('sku', $query)
                    ->orWhereHas('category', fn($q) => $q
                        ->orWhereRaw("JSON_EXTRACT(name, '$.en') like ?", ["%$query%"])
                        ->orWhereRaw("JSON_EXTRACT(name, '$.ar') like ?", ["%$query%"])

                        ->orWhereHas('parentCategory', fn($q) => 
                            $q->whereRaw("JSON_EXTRACT(name, '$.en') like ?", ["%$query%"])
                            ->orWhereRaw("JSON_EXTRACT(name, '$.ar') like ?", ["%$query%"])));
            })->latest()->get()->filter(fn($product) => $product->valid());

        $total = $products->count();

        return response()->json(['items' => ProductResource::collection($products), 'total' => $total], 200);
    }

    public function staticPage(Request $request): View
    {
        return view('frontend.pages.' . $request->route()->getName());
    }

    public function currency(Request $request, $id): RedirectResponse
    {
        $currency = Currency::query()->where('is_active', true)->find($id);

        if (!$currency)
            return redirect()->to('/');

        $request->session()->forget('active_currency');
        $currency = collect($currency->toArray());
        $request->session()->put('active_currency', json_decode(json_encode($currency)));

        return back();
    }

    public function contact(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'recaptcha' => ['required', new GoogleRecaptchaVerification()],
            'name'      => ['required', 'string', 'min:2'],
            'email'     => ['required', 'email:rfc,dns'],
            'phone'     => ['required', 'string'],
            'message'   => ['required', 'string', 'min:5'],
        ])->setAttributeNames(['name' => __('validation.attributes.your_name')]);

        if ($validator->fails())
            return redirect()->back()->withErrors($validator->errors())->with('contactResponse', [
                'type' => 'danger',
                'message' => __('frontend.failed_operation')
            ]);

        try {
            $message = Message::query()->create($validator->validated());

            if ($message)
                event(new NewContactUsMessage($message));

            return redirect()->back()->with('contactResponse', [
                'type' => $message ? 'success' : 'danger',
                'message' => $message ? __('frontend.thanks_for_your_message') : __('frontend.failed_operation')
            ]);
        } catch (\Exception $exception) {
            Log::error("Failed To Add Customer Contact Message");
            Log::error($exception->getMessage());
            return redirect()->back()->with('contactResponse', [
                'type' => 'danger',
                'message' => __('frontend.failed_operation')
            ]);
        }
    }
}
