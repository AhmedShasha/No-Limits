<?php

namespace App\Models;

use App\Models\Core\Admin;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'include_all_products', 'include_all_categories', 'apply_with_flash_sale', 'discount', 'discount_type', 'usage_limit', 'is_active', 'marketer_id', 'marketer_commission', 'expires_at'];

    const PERCENTAGE = 'percentage';
    protected $casts = [
        'expires_at' => 'datetime',
    ];

    public function marketer(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'marketer_id');
    }

    public function usages(): HasMany
    {
        return $this->hasMany(CouponUsage::class, 'coupon_id');
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'coupon_products', 'coupon_id', 'product_id');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'coupon_categories', 'coupon_id', 'category_id');
    }

    public function getIsPercentageAttribute(): bool
    {
        return $this->discount_type === self::PERCENTAGE;
    }

    public function getCouponDiscountAmountAttribute(): float
    {
        if ($this->is_percentage) {
            return $this->discount;
        }

        $currency = active_currency()->currency;

        $exchangeRate = CurrencyExchange::query()->where('code', $currency)->select('rate')->first()->rate;

        return round($exchangeRate * $this->discount, 3);
    }

    public function applyCoupon($price, $quantity = 1): float
    {
        if ($this->is_percentage)
            return max($price - ($price * $this->coupon_discount_amount / 100), 0);

        $discount = $quantity <= 1
            ? $this->coupon_discount_amount
            : $quantity * $this->coupon_discount_amount;

        return max($price - $discount, 0);
    }
}
