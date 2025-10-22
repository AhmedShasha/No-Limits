<?php

namespace App\Models;

use App\Models\Core\Country;
use App\Models\Core\Currency;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductPrice extends Model
{
    use HasFactory;

    protected $fillable = ['product_id', 'currency_id', 'country_id', 'price'];

    public function product() :BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
    public function currency() :BelongsTo
    {
        return $this->belongsTo(Currency::class, 'currency_id');
    }

    public function country() :BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_id');
    }
}
