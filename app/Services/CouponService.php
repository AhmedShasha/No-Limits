<?php


namespace App\Services;


use App\Models\Coupon;
use App\Models\CouponUsage;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CouponService
{
    public function listAllCoupons($request, $isMarketer): LengthAwarePaginator
    {
        if ($isMarketer)
            return Coupon::query()->withWhereHas('marketer', fn($q) => $q->where('id', $request->user()->id))
                ->withCount('usages')
                ->when($request->filled('search'), function ($query) use ($request) {
                    $query->where('code', 'like', "%{$request->search}%");
                })->latest()->paginate(setting('pagination', 10));


        return Coupon::query()->with('marketer')->withCount('usages')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('code', 'like', "%{$request->search}%");
            })->latest()->paginate(setting('pagination', 10));
    }

    public function createCoupon($request): bool
    {
        try {
            DB::beginTransaction();

            $coupon = Coupon::query()->create([
                'code'                         => $request->code,
                'include_all_products'         => count($request->products ?? []) === 0,
                'include_all_categories'       => count($request->categories ?? []) === 0,
                'apply_with_flash_sale'        => $request->apply_with_flash_sale,
                'discount'                     => $request->coupon_discount,
                'discount_type'                => $request->discount_type,
                'usage_limit'                  => $request->usage_limit,
                'is_active'                    => $request->is_active,
                'marketer_id'                  => $request->marketer_id,
                'marketer_commission'          => $request->marketer_commission,
                'expires_at'                   => $request->expires_at,
            ]);

            if ($request->filled('products')) {
                $coupon->products()->attach($request->products);
            }

            if ($request->filled('categories')) {
                $coupon->categories()->attach($request->categories);
            }

            DB::commit();

            return true;
        }catch (\Exception $exception){
            Log::error($exception->getMessage());

            DB::rollBack();

            return false;
        }
    }
    public function updateCoupon($coupon, $request): bool
    {
        try {
            if ($request->user()->isMarketer)
                return $this->updateCouponForMarketer($coupon, $request);

            DB::beginTransaction();

            $coupon->update([
                'code'                         => $request->code,
                'include_all_products'         => count($request->products ?? []) === 0,
                'include_all_categories'       => count($request->categories ?? []) === 0,
                'apply_with_flash_sale'        => $request->apply_with_flash_sale,
                'discount'                     => $request->coupon_discount,
                'discount_type'                => $request->discount_type,
                'usage_limit'                  => $request->usage_limit,
                'is_active'                    => $request->is_active,
                'marketer_id'                  => $request->marketer_id,
                'marketer_commission'          => $request->marketer_commission,
                'expires_at'                   => $request->expires_at,
            ]);

            $coupon->products()->sync($request->products ?? []);

            $coupon->categories()->sync($request->categories ?? []);

            DB::commit();

            return true;
        }catch (\Exception $exception){
            Log::error($exception->getMessage());

            DB::rollBack();

            return false;
        }
    }

    private function updateCouponForMarketer($coupon, $request)
    {
        if ($request->user()->id === $coupon->marketer_id)
            return $coupon->update([
                'code'  => $request->code
            ]);

        return false;
    }
    public function getCouponUsages($coupon, $isMarketer): LengthAwarePaginator
    {
        return CouponUsage::query()
            ->where('coupon_id', $coupon->id)
            ->when($isMarketer, fn($q) => $q->whereHas('coupon', fn($q) => $q->where('marketer_id', $coupon->marketer_id)))
            ->with('order.currency', 'customer')->paginate();
    }


    public function deleteCoupon($coupon): bool
    {
        return $coupon->delete();
    }
}
