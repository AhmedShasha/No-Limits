<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FlashSale extends Model
{
    use HasFactory;

    protected $fillable = [
        'discount_type',
        'discount_amount',
        'start',
        'end',
        'is_active'
    ];


    public function getStartAttribute(): string
    {
        return Carbon::parse($this->attributes['start'])->format('Y-m-d');
    }

    public function getEndAttribute(): string
    {
        return Carbon::parse($this->attributes['end'])->format('Y-m-d');
    }
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'flash_sale_id');
    }
}
