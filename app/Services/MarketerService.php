<?php


namespace App\Services;


use App\Enums\PayoutStatus;
use App\Models\Core\Admin;
use App\Models\Core\Role;
use App\Models\MarketerCommission;
use App\Models\Payout;
use Illuminate\Database\Eloquent\Collection;

class MarketerService
{
    public function listAllMarketers(): Collection
    {
        return Admin::query()
            ->whereHas('role', fn ($query) => $query->where('name', Role::MARKETER_ROLE))
            ->withSum('wallet', 'amount')
            ->withSum('commissions', 'commission')
            ->get();
    }

    public function changeApprovingStatus($marketer): bool
    {
        $marketer->update([
            'is_approved' => !$marketer->is_approved
        ]);

        return true;
    }

    public function listOrdersAndCommissions($marketer): array
    {
        $orders = MarketerCommission::query()->where('marketer_id', $marketer->id)
            ->with('order', 'customer', 'coupon')->paginate(pageName: 'usagePage');

        $payouts = Payout::query()->where('marketer_id', $marketer->id)
            //->where('is_approved_before', true)
            //->where('status', '!=', PayoutStatus::APPROVED->value)
            ->with('user')->paginate(pageName: 'payoutPage');

        return [
            'items' => $orders,
            'payouts' => $payouts
        ];
    }
    public function deleteMarketer($marketer): bool
    {
        return $marketer->delete();
    }
}
