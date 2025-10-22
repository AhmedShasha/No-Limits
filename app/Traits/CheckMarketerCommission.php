<?php

namespace App\Traits;


use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Core\Admin;
use App\Models\CouponUsage;
use App\Models\MarketerCommission;
use Illuminate\Support\Facades\DB;

trait CheckMarketerCommission
{
    public function handleAddCommission($order, $withCod = false)
    {
        $payment = $order?->fresh('payment')?->payment;

        // check here if order is card payment and is paid or not
        if($order && $payment && ($payment->payment_method === PaymentMethod::CARD->value || $withCod) && $payment->status === PaymentStatus::PAID->value) {

            if ($coupon = CouponUsage::query()->where('order_id', $order->id)
                ->withWhereHas('marketer', fn($query) => $query->where('is_approved', 1))
                ->where('commission_amount', '>', 0)->first()) {

                DB::transaction(function () use ($order, $coupon) {
                    $marketer = Admin::query()->where('id', $coupon->marketer_id)->lockForUpdate()->first();

                    MarketerCommission::query()->create([
                        'order_id'    => $order->id,
                        'coupon_id'   => $coupon->coupon_id,
                        'user_id'     => $coupon->user_id,
                        'marketer_id' => $marketer->id,
                        'commission'  => $coupon->commission_amount,
                    ]);

                    $marketer->increment('debit', $coupon->commission_amount);
                });
            }
        }
    }
    public function handleCancelCommission($order)
    {
        $payment = $order?->fresh('payment')?->payment;

        // check here if order is card payment and is paid or not
        if($order && $payment && $payment->payment_method === PaymentMethod::CASH_ON_DELIVERY->value && $payment->status === PaymentStatus::PENDING->value) {

            if ($coupon = CouponUsage::query()->where('order_id', $order->id)
                ->withWhereHas('marketer', fn($query) => $query->where('is_approved', 1))
                ->where('commission_amount', '>', 0)->first()) {

                DB::transaction(function () use ($order, $coupon) {
                    $marketer = Admin::query()->where('id', $coupon->marketer_id)->lockForUpdate()->first();

                    $isDeleted = MarketerCommission::query()
                        ->where('order_id', $order->id)
                        ->where('coupon_id', $coupon->coupon_id)
                        ->where('user_id', $coupon->user_id)
                        ->where('marketer_id', $marketer->id)
                        ->delete();

                    if ($isDeleted) {
                        $marketer->decrement('debit', $coupon->commission_amount);
                    }

                });
            }
        }
    }
}
