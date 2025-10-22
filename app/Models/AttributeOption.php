<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class AttributeOption extends Model
{
    use HasFactory, HasTranslations,SoftDeletes;

    protected $fillable = ['name', 'attribute_id'];

    public $translatable = ['name'];

    protected function asJson($value) :string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }

    public function getCreatedAtAttribute($value) :string
    {
        return Carbon::parse($value)->format(standard_date_format());
    }

    public function getDeletedAtAttribute($value) :string
    {
        return Carbon::parse($value)->format(standard_date_format());
    }

    public function attribute() :BelongsTo
    {
        return $this->belongsTo(Attribute::class, 'attribute_id');
    }
}
