<?php

namespace App\Models\Core;

use App\Models\Tax;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Currency extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function countries() :BelongsToMany
    {
        return $this->belongsToMany(Country::class, 'country_currencies', 'currency_id', 'country_id');
    }

    public function defaultCountry()
    {
        return $this->countries->first();
    }


    public function tax() :HasOne
    {
        return $this->hasOne(Tax::class, 'currency_id');
    }
}
