<?php

namespace App\Services\Payment;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;

interface PaymentGatewayInterface
{
    public function process(Order $order) :array|null;
    public function callback(array $data) :bool;
    public function webhook(array $body, array $additional) :bool;
}
