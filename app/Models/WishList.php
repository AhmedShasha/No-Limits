<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class WishList extends Model
{
    use HasFactory;

    protected $fillable = ['visitable_type', 'visitable_id', 'ip', 'product_id'];

    public function visitable() :MorphTo
    {
        return $this->morphTo();
    }

    public function product() :BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
