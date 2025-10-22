<?php

namespace App\Models\Core;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function currencies()
    {
        return $this->belongsToMany(Currency::class, 'country_currencies', 'country_id', 'currency_id');
    }

    public function languages()
    {
        return $this->belongsToMany(Language::class, 'country_languages', 'country_id', 'language_id');
    }

    public function getPhoneAttribute($value)
    {
        return implode(', ', json_decode($value));
    }
}
