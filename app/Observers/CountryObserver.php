<?php

namespace App\Observers;

use App\Models\Core\Country;

class CountryObserver
{

    public function updated(Country $country)
    {
        $country->currencies()->update([
            'is_active' => $country->is_active
        ]);

        $country->languages()->update([
            'is_active' => $country->is_active
        ]);

        $country->languages()->where('code', 'en')->update(['is_active' => 1]);

    }
}
