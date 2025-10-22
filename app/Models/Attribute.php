<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Attribute extends Model
{
    use HasFactory, HasTranslations, SoftDeletes;

    protected $fillable = ['id', 'name', 'is_configurable', 'code'];

    public $translatable = ['name'];


    public function getCreatedAtAttribute($value)
    {
        return Carbon::parse($value)->format(standard_date_format());
    }

    protected function asJson($value) :string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }

    public function getDeletedAtAttribute($value)
    {
        return Carbon::parse($value)->format(standard_date_format());
    }


    public function options() :HasMany
    {
        return $this->hasMany(AttributeOption::class, 'attribute_id');
    }

    public function variants() :BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_variants','attribute_id', 'product_id');
    }

}
