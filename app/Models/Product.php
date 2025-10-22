<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\File;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class Product extends Model implements HasMedia
{
    use HasFactory, HasTranslations, InteractsWithMedia, SoftDeletes;

    protected $fillable = [
        'sku', 'name', 'code', 'parent_id', 'quantity', 'brand_id', 'category_id',
        'is_new', 'is_visible', 'is_best', 'is_default', 'can_apply_coupons',
        'description', 'type', 'feature_image', 'quantity_is_important', 'video_url', 'is_out_of_stock',
        'flash_sale_discount_type', 'flash_sale_discount_amount', 'flash_sale_start', 'flash_sale_end', 'flash_sale_id',
    ];


    public $translatable = ['name', 'description'];

    protected $casts = [
      'is_new'     => 'boolean',
      'is_best'    => 'boolean',
      'is_visible' => 'boolean',
      'is_default' => 'boolean',
      'can_apply_coupons'     => 'boolean',
      'quantity_is_important' => 'boolean',
    ];

    const SIMPLE_TYPE    = 'simple';
    const COMPOSITE_TYPE = 'composite';

    public function isSimple() :bool
    {

        return $this->type === self::SIMPLE_TYPE;
    }

    protected function asJson($value) :string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }

    public function meta() :HasOne
    {
        return $this->hasOne(ProductMetaDetails::class, 'product_id');
    }

    public function prices() :HasMany
    {
        return $this->hasMany(ProductPrice::class, 'product_id');
    }


    public function childs() :HasMany
    {
        return $this->hasMany(Product::class, 'parent_id');
    }

    public function def() :HasOne
    {
        return $this->hasOne(Product::class, 'parent_id')
            ->where('is_default', 1);
    }

    public function default()
    {
        return $this->childs()->where('is_default', 1)->first();
    }

    public function customPrices() :HasMany
    {
        return $this->hasMany(CustomPrice::class, 'product_id');
    }

    public function comparisonTable() :HasMany
    {
        return $this->hasMany(ComparisonTable::class, 'product_id')->orderBy('locale');
    }

    public function parentProduct() :belongsTo
    {
        return $this->belongsTo(Product::class, 'parent_id');
    }
    public function variants() :BelongsToMany
    {
        return $this->belongsToMany(Attribute::class, 'product_variants','product_id', 'attribute_id');
    }

    public function taxes() :HasMany
    {
        return $this->hasMany(ProductTax::class, 'product_id');
    }

    public function attributes() :HasMany
    {
        return $this->hasMany(ProductAttributeValue::class, 'product_id');
    }

    public function _attributes() :HasMany
    {
        return $this->hasMany(ProductAttributeValue::class, 'product_id');
    }


    public function videos() :HasMany
    {
        return $this->hasMany(ProductVideo::class, 'product_id');
    }

    public function reviews() :HasMany
    {
        return $this->hasMany(Review::class, 'product_id');
    }

    public function tags() :BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'product_tag', 'product_id', 'tag_id');
    }

    public function category() :BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function brand() :BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function flashSale() :HasOne
    {
        return $this->hasOne(FlashSale::class, 'flash_sale_id')->where('is_active', 1);
    }

    public function hasMultiplePricing() :bool
    {
        return $this->type === self::COMPOSITE_TYPE;
    }


    public function isFlashSaleActive()
    {
        $now = Carbon::now();

        return $this->flash_sale_id && $this->flash_sale_discount_amount &&
            Carbon::parse($this->flash_sale_start)->lessThan($now) &&
            Carbon::parse($this->flash_sale_end)->greaterThanOrEqualTo($now);
    }
    public function flashSaleDiscountTypeIsFixedAmount() :bool
    {
        return $this->flash_sale_discount_type === 'fixed_amount';
    }

    public function getFlashSaleAmountAttribute($d) :string
    {
        return sprintf('%s%% OFF', round($this->flash_sale_discount_amount ?? 0, 2));
    }
    public function getCreatedAtAttribute($date) :string
    {
        return Carbon::parse($date)->format(standard_date_time_format());
    }

    public function getDeletedAtAttribute($date) :string
    {
        return Carbon::parse($date)->format(standard_date_time_format());
    }

    public function getFrontendPriceAttribute() :string
    {
        if (auth('vendor')->user() && auth('vendor')->user()->is_approved){
            $price = $this->isSimple() ? $this->simplePrice() : $this->compositePrice();
            $price-= $price * setting('discount', 0) / 100;
            $this->attributes['final_price'] = $price;
            $this->attributes['final_price_after_sale'] = $price;
            $this->attributes['displayed_price'] = sprintf('%s %s', isRtl() ? $price : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : $price);
            $this->attributes['displayed_price_after_sale'] = sprintf('%s %s', isRtl() ? $price : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : $price);

            return  $this->attributes['displayed_price'];
        }


        $price = $this->isSimple() ? $this->simplePrice() : $this->compositePrice();
        $priceAfterSale = $this->applyFlashSale($price);

        $this->attributes['final_price'] = $price;
        $this->attributes['final_price_after_sale'] = $priceAfterSale;
        $this->attributes['displayed_price'] = sprintf('%s %s', isRtl() ? $price : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : $price);
        $this->attributes['displayed_price_after_sale'] = sprintf('%s %s', isRtl() ? $priceAfterSale : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : $priceAfterSale);

        return  $this->attributes['displayed_price'];
    }

    public function applyFlashSale($amount) :float
    {
        if ($this->isFlashSaleActive() && !auth('vendor')->user()){
            // apply flash sale percentage amount only
            if (!$this->flashSaleDiscountTypeIsFixedAmount()){
                return $amount - ($amount * min(max(0, $this->flash_sale_discount_amount), 100) / 100);
            }
        }

        return $amount;
    }
    public function childPrice($withCurrency = true)
    {
        $price = optional($this->prices()->where('currency_id', active_currency()->id)->first())->price;

        $price = isset($price) ? max($price, 0) : 0;

        if (auth('vendor')->user() && auth('vendor')->user()->is_approved){
            $price-= $price * min(abs(setting('discount', 0)), 100) / 100;
        }

        return $withCurrency
            ? sprintf('%s %s', isRtl() ? $price : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : $price)
            : $price;
    }
    private function simplePrice()
    {
        $price = optional($this->prices()->where('currency_id', active_currency()->id)->first())->price;

        return isset($price) ? max($price, 0) : 0;
    }

    private function compositePrice() :float
    {
        $price = optional($this->default()->prices()->where('currency_id', active_currency()->id)->first())->price;

        return isset($price) ? max($price, 0) : 0;
    }

    public function valid() :bool
    {
        try{
           return (($this->isSimple() && $this->prices->count() > 0 && ($this->isStandAloneProduct() || $this->childs->count() > 0))
           || (!$this->isSimple() && $this->childs?->count() > 0 && $this->default()?->prices?->count() > 0))
           && $this->is_visible
           && (float) str_replace([currency_symbol(active_currency()->currency), ' '], '', $this->frontendPrice) > 0;
        }catch(\Exception $e){
            return false;
        }

    }

    public function isStandAloneProduct() :bool
    {
        return $this->type === Product::SIMPLE_TYPE && $this->variants()->count() === 1 &&  $this->variants()->first()->is_configurable && with_no_attribute($this->variants()->first());
    }

    protected static function boot()
    {
        parent::boot();

        self::forceDeleting(function ($model){
            foreach ($model->media as $media){
                $path = $media->getPath();
                if (File::exists($path))
                    File::delete($path);
            }
        });
    }

}
