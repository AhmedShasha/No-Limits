<?php

namespace App\Enums;

enum PaymentMethod :string
{
    case CARD = 'card';
    case PAYPAL = 'paypal';
    case CASH_ON_DELIVERY = 'cod';
    case CRYPTOCURRENCY = 'cryptocurrency';
    case BANK = 'bank';
    case WALLET = 'wallet';
}
