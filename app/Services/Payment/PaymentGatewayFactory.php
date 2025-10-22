<?php

namespace App\Services\Payment;

use App\Services\Payment\Gateway\PaymobGateway;
use App\Services\Payment\Gateway\PaymobGatewayV2;
use Exception;
use Illuminate\Support\Str;

class PaymentGatewayFactory
{
    public static function create($currency)
    {
        $gateway = match (Str::lower($currency)){
            'egp'  => PaymobGatewayV2::class,
            default => null,
        };

        if ($gateway && (new $gateway) instanceof PaymentGatewayInterface)
            return new $gateway($currency);

        throw new Exception("invalid payment gateway");
    }
}
