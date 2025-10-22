<?php


namespace App\Services;


use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Traits\CheckMarketerCommission;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class OrderService
{
    use CheckMarketerCommission;

    public function index($request) :LengthAwarePaginator
    {
        $sort = Arr::get(['latest' => 'desc', 'oldest' => 'asc'], Str::lower($request->sort), 'desc');

        $status = in_array(Str::lower($request->status), array_keys(order_status()));

        $method = in_array(Str::lower($request->method), array_keys(payment_methods()));

        $payment = in_array(Str::lower($request->payment), array_keys(payment_status()));

        $keyword = $request->search;

        return Order::query()
            ->with('items', 'payment', 'orderable')
            ->withCount('items')
            ->when($status, fn($query) => $query->where('status', $request->status))
            ->when($request->filled('from'), fn($query) => $query->whereDate('created_at', '>=', Carbon::parse($request->from)))
            ->when($request->filled('to'), fn($query) => $query->whereDate('created_at', '<', Carbon::parse($request->to)))
            ->when($request->filled('search'), function ($query) use ($keyword){
                $query->where('id', $keyword)
                ->orWhere('amount', $keyword)
                ->orWhere('tax', $keyword)
                ->orWhere('discount', $keyword)
                ->orWhere('coupon', 'like', "%$keyword%")
                ->orWhereHas('currency', fn($q) => $q->where('currency', $keyword))
                ->orWhereHas('items', fn($q) => $q->whereHas('product', fn($q) => $q->where('name', 'like',"%$keyword%")->orWhere('sku', $keyword)));
            })
            ->when($payment, fn($q) => $q->whereHas('payment', fn($q) => $q->where('status', $request->payment)))
            ->when($method, fn($q) => $q->whereHas('payment', fn($q) => $q->where('payment_method', $request->method)))
            ->orderBy('created_at', $sort)
            ->paginate(setting('pagination', 10));
    }

    public function show($order) :Model
    {
        return Order::query()->with('items.product.parentProduct', 'payment', 'orderable')
            ->where('id', $order->id)->first();
    }

    public function update($request, Order $order)
    {
        $order_status = array_map(fn($item) => $item->value, OrderStatus::cases());

        if ($request->status) {
            if (in_array($request->status, $order_status)){
                return $order->update(['status' => $request->status]);
            }

            return false;
        }

        if ($request->payment_status && $order->payment->payment_method === PaymentMethod::CASH_ON_DELIVERY->value) {
            if (in_array($request->payment_status, [PaymentStatus::PAID->value, PaymentStatus::PENDING->value])){

                $order->payment->update(['status' => $request->payment_status]);

                if ($request->payment_status === PaymentStatus::PAID->value){
                    $this->handleAddCommission($order, true);
                }

                if ($request->payment_status === PaymentStatus::PENDING->value){
                    $this->handleCancelCommission($order);
                }

                return true;
            }

            return false;
        }

        abort(403);
    }

}
