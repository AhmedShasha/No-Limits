<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Review extends Model
{
    use HasFactory;

    protected $fillable = ['product_id', 'reviewer_type', 'reviewer_id', 'comment', 'rate', 'email', 'name', 'status'];

    protected $casts = [
        'status' => 'boolean'
    ];

    public function reviewer() :MorphTo
    {
        return $this->morphTo();
    }

    public function product() :BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function getTypeAttribute() :string
    {
       return $this->reviewer_type
           ? $this->reviewer_type === User::class
                ? __('backend.type_user')
                : __('backend.type_vendor')
           : __('backend.type_normal_user');
    }
}
