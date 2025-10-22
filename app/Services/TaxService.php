<?php


namespace App\Services;


use App\Models\Core\Currency;
use App\Models\Tax;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;

class TaxService
{
    public function index() :Collection
    {
        return Currency::query()->with('tax', 'countries')->where('is_active', true)->get();
    }

    public function store($request)
    {
        try {
            foreach ($request->vat as $currency => $value){
                Tax::query()->updateOrCreate(
                    ['currency_id' => $currency],
                    [
                        'vat'     => $value,
                        'cod_vat' => Arr::get($request->input('cod_vat', []), $currency, 0)
                    ]
                );
            }
            return true;
        }catch (\Exception $exception){
            Log::error($exception->getMessage());
            Log::error('Failed to save general taxes');
            return  false;
        }

    }
}
