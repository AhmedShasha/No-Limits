<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Translatable\HasTranslations;

class Category extends Model implements HasMedia
{
    use HasFactory, HasTranslations, SoftDeletes, InteractsWithMedia;

    protected function asJson($value) :string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }

    protected $fillable = ['id', 'name', 'parent_id'];

    public $translatable = ['name'];

    public function getCreatedAtAttribute($value) :string
    {
        return Carbon::parse($value)->format(standard_date_format());
    }

    public function getDeletedAtAttribute($value) :string
    {
        return Carbon::parse($value)->format(standard_date_format());
    }

    public function products() :HasMany
    {
        return $this->hasMany(Product::class, 'category_id');
    }


    public function subCategories() :HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function parentCategory() :BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }
}
