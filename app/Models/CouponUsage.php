<?php

namespace App\Models;

use App\Models\Core\Admin;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CouponUsage extends Model
{
    use HasFactory;

    protected $fillable = ['coupon_id', 'order_id', 'user_id', 'coupon', 'discount_amount', 'commission_amount', 'marketer_id'];

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class, 'coupon_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function marketer(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'marketer_id');
    }
}
