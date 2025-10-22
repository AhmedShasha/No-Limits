<?php

namespace App\Models;

use App\Models\Core\Admin;
use App\Models\Core\Currency;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class Cart extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = ['type', 'owner_id', 'invoice_number', 'tax', 'discount', 'expire_at', 'is_active', 'usage_count', 'note'];

    public $translatable = ['note'];

    const GENERAL_TYPE = 'general';
    const PROMOTION_TYPE = 'promotion';
    public function sales() :BelongsTo
    {
        return $this->belongsTo(Admin::class, 'owner_id');
    }

    public function items() :HasMany
    {
        return $this->hasMany(CartItem::class, 'cart_id');
    }

    public function scopeOwner(Builder $builder) :void
    {
        $builder->where('owner_id', request()->user()->id);
    }

    public function scopeType(Builder $builder, string $type) :void
    {
        $builder->where('type', $type);
    }

    public function getCreatedAtAttribute($date) :string
    {
        return Carbon::parse($date)->format(standard_date_time_format());
    }

    public function getExpireAtAttribute($date) :string
    {
        return Carbon::parse($date)->format(standard_date_time_format());
    }

    public function getAliasTaxAttribute($value) :string
    {
        $data = '';
        $value = json_decode($this->tax, true);
        if (is_array($value))
            foreach ($value as $currency => $tax){
                $currencyName = Currency::query()->where('id', $currency)
                    ->where('is_active', true)->first();


                $data.= sprintf('<span class="badge badge-light-danger">%s %s</span> ', ($tax['type'] ?? '_') === 'percentage' ? '%' : $currencyName->currency, $tax['value'] ?? $tax);

            }

        return  $data;
    }

    public function discountAmount($currencyId) :float|int
    {
        $discounts = json_decode($this->discount ?? '', true) ?? [];

        if (isset($discounts[$currencyId])){
            return $discounts[$currencyId]['value'] ?? $discounts[$currencyId] ?? 0;
        }

        return 0;
    }
    public function discountType($currencyId) :string
    {
        $discounts = json_decode($this->discount ?? '', true) ?? [];

        if (isset($discounts[$currencyId])){
            return $discounts[$currencyId]['type'] ?? 'fixed_amount';
        }

        return 'fixed_amount';
    }

    public function taxAmount($currencyId) :float|int
    {
        $taxes = json_decode($this->tax ?? '', true) ?? [];

        if (isset($taxes[$currencyId])){
            return $taxes[$currencyId]['value'] ?? $taxes[$currencyId] ?? 0;
        }

        return 0;
    }
    public function taxType($currencyId) :string
    {
        $taxes = json_decode($this->tax ?? '', true) ?? [];

        if (isset($taxes[$currencyId])){
            return $taxes[$currencyId]['type'] ?? 'fixed_amount';
        }

        return 'fixed_amount';
    }
    public function getTaxFormattedAttribute() :string
    {
        $currency = active_currency();

        $symbol   = $this->taxType($currency->id) === 'percentage' ? '%' : currency_symbol();

        return sprintf('%s %s', isRtl() ? $this->taxAmount($currency->id) : $symbol, isRtl() ? $symbol : $this->taxAmount($currency->id));
    }
    public function getDiscountFormattedAttribute() :string
    {
        $currency = active_currency();

        $symbol   = $this->discountType($currency->id) === 'percentage' ? '%' : currency_symbol();

        return sprintf('%s %s', isRtl() ? $this->discountAmount($currency->id) : $symbol, isRtl() ? $symbol : $this->discountAmount($currency->id));
    }
    public function getAliasDiscountAttribute($value) :string
    {
        $data = '';
        $value = json_decode($this->discount, 1);
        if (is_array($value))
            foreach ($value as $currency => $discount){
                $currencyName = Currency::query()->where('id', $currency)->where('is_active', true)->first();

                $data.= sprintf('<span class="badge badge-light-danger">%s %s</span> ', ($discount['type'] ?? '_') === 'percentage' ? '%' : $currencyName->currency, $discount['value'] ?? $discount);
            }

        return  $data;
    }

    public function getExpireDateAttribute()
    {
        return Carbon::parse($this->attributes['expire_at'])->format('Y-m-d');
    }
    public function generateInvoiceNumber()
    {
        do{
            $number = fake()->numerify('#######');
        } while (Cart::query()->where('invoice_number', $number)->exists());

        $this->attributes['invoice_number'] = $number;
    }

    public function isActive():bool
    {
       return $this->is_active && Carbon::parse($this->attributes['expire_at'])->greaterThanOrEqualTo(today());
    }


    public function isValid() :bool
    {
        $currentTax = $this->currentTaxCurrency;

        $currentDiscount = $this->currentDiscountCurrency;

        $isValidOffer = true;

        foreach ($this->items as $item){
            if (!$item->product){
                $isValidOffer = false;
                break;
            }

            $isValidOffer = is_null($item->product->parent_id) ? $item->product->valid() : $item->product->parentProduct->valid();

            if (!$isValidOffer)
                break;
        }

        return ($isValidOffer && !is_null($currentTax) && !is_null($currentDiscount) && Carbon::parse(strtotime($this->expire_at))->lessThanOrEqualTo(now()));
    }

    public function getCurrentTaxCurrencyAttribute() :float|null
    {
        return $this->taxAmount(active_currency()->id);
    }

    public function getCurrentDiscountCurrencyAttribute() :float|null
    {
        return $this->discountAmount(active_currency()->id);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model){
            $model->generateInvoiceNumber();
        });
    }

}
