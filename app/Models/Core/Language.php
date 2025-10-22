<?php

namespace App\Models\Core;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
        'rtl' => 'boolean',
    ];


    public function countries()
    {
        return $this->belongsToMany(Country::class, 'country_languages','language_id', 'country_id');
    }

}
