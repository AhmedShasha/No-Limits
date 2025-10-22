<?php


namespace App\Services;


use App\Models\MarketerCommission;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class CommissionService
{
    public function index($request) :LengthAwarePaginator
    {
        $search = $request->search;

        return MarketerCommission::query()
            ->where('marketer_id', $request->user()->id)
            ->with('coupon', 'customer')
            ->when($request->filled('search'), function ($query) use ($search){
                $query->whereHas('order', fn($q) => $q->where('id', $search))
                    ->whereHas('customer', fn($q) => $q->where('name', 'LIKE', "%$search%"))
                    ->orWhereHas('coupon', fn($q) => $q->where('code', $search));
            })->latest('created_at')->paginate(setting('pagination'));
    }
}
