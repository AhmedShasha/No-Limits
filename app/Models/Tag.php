<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Tag extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = ['name'];

    public $translatable = ['name'];

    protected function asJson($value) :string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }

    public function getCreatedAtAttribute($value)
    {
        return Carbon::parse($value)->format(standard_date_format());
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_tag', 'tag_id', 'product_id');
    }

}
