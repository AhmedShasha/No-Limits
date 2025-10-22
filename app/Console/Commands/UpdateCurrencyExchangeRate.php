<?php

namespace App\Console\Commands;

use App\Models\CurrencyExchange;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class UpdateCurrencyExchangeRate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'exchange-rate:update';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update exchange rate based on egp';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $response = Http::withHeaders([
            'apikey' => config('services.currency.apikey'),
        ])->get('https://api.currencyapi.com/v3/latest', [
            'base_currency' => 'EGP',
            'type'          => 'fiat'
        ]);


        $currencies = $response->json('data');

        foreach ($currencies ?? [] as $currency => $currencyDetails) {
            CurrencyExchange::query()->updateOrCreate(['currency' => $currency], [
               'code' => $currencyDetails['code'],
               'rate' => $currencyDetails['value'],
            ]);
        }
    }
}
