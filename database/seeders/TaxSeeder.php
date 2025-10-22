<?php

namespace Database\Seeders;

use App\Models\Core\Currency;
use App\Models\Tax;
use Illuminate\Database\Seeder;

class TaxSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Tax::query()->create([
            'currency_id' => Currency::query()->where('currency', 'EGP')->value('id'),
            'code'        => 'EGYPT_VAT',
            'vat'         => '14'
        ]);

        Tax::query()->create([
            'currency_id' => Currency::query()->where('currency', 'USD')->value('id'),
            'code'        => 'USA_VAT',
            'vat'         => '2.5'
        ]);
    }
}
