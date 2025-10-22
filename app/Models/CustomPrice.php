<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomPrice extends Model
{
    use HasFactory;

    protected $fillable = ['product_id', 'quantity', 'impact', 'impact_type', 'is_percentage'];

    public function product() :BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
