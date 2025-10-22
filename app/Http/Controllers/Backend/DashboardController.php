<?php

namespace App\Http\Controllers\Backend;

use App\Enums\PayoutStatus;
use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Core\Currency;
use App\Models\Core\Vendor;
use App\Models\MarketerCommission;
use App\Models\Order;
use App\Models\Payout;
use App\Models\Product;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

    public function index(Request $request)
    {
        $data = $request->user()->isMarketer
            ? $this->marketerView($request)
            : $this->adminView($request);

        return view('backend.dashboard.' . $data['view'], $data);
    }


    private function adminView($request): array
    {
        $categories = Category::query()->count();
        $brands     = Brand::query()->count();
        $tags       = Tag::query()->count();
        $products   = Product::query()->count();
        $users      = User::query()->count();
        $vendors    = Vendor::query()->count();
        $orders     = Order::query()->count();
        $dayOrders  = Order::query()->whereDay('created_at', today())->count();
//        $total      = Order::query()->get()->groupBy('currency_id')->map(function ($group, $row){
//            return $group->sum('amount') . ' ' . currency_symbol(Currency::query()->find($row)->value('currency'));
//        })->toArray();

        $total = [];

        $view = 'index';

        return get_defined_vars();
    }


    private function marketerView($request): array
    {
        $marketerId = $request->user()->id;

        $wallet = Payout::query()
            ->where('marketer_id', $marketerId)
            ->where('is_approved_before', 1)
            ->where('status', PayoutStatus::APPROVED->value)
            ->sum('amount') ?? 0;

        $totalCommissions = MarketerCommission::query()
            ->where('marketer_id', $marketerId)
            ->sum('commission') ?? 0;


        $unpaidCommissions = $totalCommissions - $wallet;

        $view = 'marketer';

        return get_defined_vars();
    }
}
