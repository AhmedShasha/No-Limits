<?php

namespace App\Http\Middleware;

use App\Models\Core\Currency;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CurrencyMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->session()->has('active_currency')){
            $this->useBuiltInMethod($request);
        }

        /*
        if (!$request->session()->has('active_currency') || Currency::query()->where('is_active', 0)->where('id', active_currency()->id)->exists()){
            $currency = collect(Currency::query()->select('id', 'currency')
                ->where('is_active', true)->first()->toArray());
            $request->session()->put('active_currency', json_decode(json_encode($currency)));
        }
        */
        return $next($request);
    }


    private function useBuiltInMethod($request)
    {
        $currencyCode = geoip()->getLocation($request->ip)->currency;

        if (!in_array($currencyCode, ['EGP', 'AED'])){
            $currencyCode = 'AED';
        }

        $currency = $this->getCurrency($currencyCode);

        $request->session()->put('active_currency', json_decode(json_encode($currency)));
    }
    private function useThirdPartyMethod($request): void
    {
        try {
            $response = Http::post('https://ipapi.co/'.$request->ip().'/json/?lang=en')->json();

            if ($response && strtolower($response['country_name']) === 'egypt'){
                $currency = $this->getCurrency('EGP');
            }

            if (!isset($currency)){
                $currency = $this->getCurrency('AED');
            }

            $request->session()->put('active_currency', json_decode(json_encode($currency)));

        }catch (\Exception $exception){
            Log::error($exception->getMessage());
        }
    }

    private function getCurrency($currency)
    {
        return collect(Currency::query()
            ->select('id', 'currency')
            ->where('currency', $currency)
            ->first()
            ->toArray());
    }
}
