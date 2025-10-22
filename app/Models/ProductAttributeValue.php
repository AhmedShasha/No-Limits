<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductAttributeValue extends Model
{
    use HasFactory;

    protected $fillable = ['product_id', 'attribute_option_id'];

    public function option() :BelongsTo
    {
        return $this->belongsTo(AttributeOption::class, 'attribute_option_id', 'id');
    }

    public function product() :BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}
