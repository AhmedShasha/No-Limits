<?php

namespace App\Models;

use App\Models\Core\Currency;
use App\Models\Core\Vendor;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['orderable_type', 'orderable_id', 'amount', 'tax', 'shipping_amount', 'discount', 'shipping', 'status', 'currency_id', 'coupon'];

    public function orderable() :MorphTo
    {
        return $this->morphTo();
    }

    public function items() :HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function currency() :BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function getHasCouponAttribute() :bool
    {
        return !empty($this->coupon);
    }

    public function getTypeAttribute()
    {
        return [
           User::class   => __('backend.type_user') ,
           Vendor::class => __('backend.type_vendor') ,
        ][$this->orderable_type];
    }

    public function getCreatedAtAttribute($date) :string
    {
        return Carbon::parse($date)->format(standard_date_time_format());
    }

    public function getUpdatedAtAttribute($date) :string
    {
        return Carbon::parse($date)->format(standard_date_time_format());
    }

    public function orderStatus($key = 'name')
    {
        return order_status()[$this->status][$key];
    }

    public function setShippingAttribute($value)
    {
        $this->attributes['shipping'] = json_encode($value);
    }
    public function getShippingAddressAttribute()
    {
        return json_decode($this->shipping, true);
    }

    public function payment() :HasOne
    {
        return $this->hasOne(Payment::class);
    }

}
