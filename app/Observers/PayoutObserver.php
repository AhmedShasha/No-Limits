<?php

namespace App\Observers;

use App\Enums\PayoutStatus;
use App\Models\Payout;
use App\Notifications\PayoutStatusChangedNotification;

class PayoutObserver
{
    public function created(Payout $payout): void
    {
        if ($payout->status == PayoutStatus::APPROVED->value){
            $payout->marketer->notify(new PayoutStatusChangedNotification($payout));
        }
    }

    public function updated(Payout $payout): void
    {
        if ($payout->is_approved_before && in_array($payout->status, [PayoutStatus::APPROVED->value, PayoutStatus::REJECTED->value])){
            $payout->marketer->notify(new PayoutStatusChangedNotification($payout));
        }
    }
}
