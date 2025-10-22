<?php

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Product;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

if (!function_exists('delete_product_media')){
    function delete_product_media($productIds){
        Media::query()->where('model_type', Product::class)
            ->whereIn('model_id', $productIds)->each(function ($media){
                $path = $media->getPath();
                if (File::exists($path))
                    File::delete($path);
                $media->delete();
            });
    }
}

if (!function_exists('active_currency')){
    function active_currency(){
       return optional(session('active_currency'));
    }
}

if (!function_exists('money_with_currency')){
    function money_with_currency($moneyAmount) :string {
        $moneyAmount = round(max(0, $moneyAmount), 3);

        return sprintf('%s %s', isRtl() ? $moneyAmount : currency_symbol(active_currency()->currency), isRtl() ? currency_symbol(active_currency()->currency) : $moneyAmount);
    }
}

if (!function_exists('currency_symbol')){
    function currency_symbol($currency = null){
        if (is_null($currency))
            $currency = active_currency()->currency;

        $symbols = [
            'ar' => [
                'usd' => 'دولار',
                'eur' => 'جنيه استرلينى',
                'egp' => 'ج.م',
                'aed' => 'د.إ',
                'sar' => 'ر.س',
            ],
            'en' => [
                'usd' => '$',
                'eur' => '€',
                'egp' => '£',
                'aed' => 'Dhs',
                'sar' => 'SAR',
            ]
        ];

        $source = isset($symbols[app()->getLocale()]) ? $symbols[app()->getLocale()] : $symbols['ar'];
        return Arr::get($source, Str::lower($currency), 'usd');
    }
}

if (!function_exists('order_status')){
    function order_status() :array {
        return [
            OrderStatus::PENDING->value     => ['name' => __('backend.order_pending_status'), 'color' => 'danger'],
            OrderStatus::PROCESSING->value  => ['name' => __('backend.order_processing_status'), 'color' => 'warning'],
            OrderStatus::SHIPPED->value     => ['name' => __('backend.order_shipped_status'), 'color' => 'info'],
            OrderStatus::DELIVERED->value   => ['name' => __('backend.order_delivered_status'), 'color' => 'success'],
        ];
    }
}

if (!function_exists('payment_status')){
    function payment_status() :array {
        return [
            PaymentStatus::PENDING->value  => ['name' => __('backend.payment_pending_status'), 'color' => 'info'],
            PaymentStatus::PAID->value     => ['name' => __('backend.payment_paid_status'),    'color' => 'success'],
            PaymentStatus::FAILED->value   => ['name' => __('backend.payment_failed_status'),  'color' => 'danger'],
            //PaymentStatus::REFUND->value   => ['name' => __('backend.payment_refund_status'),  'color' => 'dark'],
        ];
    }
}

if (!function_exists('payment_methods')){
    function payment_methods() :array {
        return [
            PaymentMethod::CASH_ON_DELIVERY->value => ['name' => __('backend.payment_method_cod'), 'color' => 'warning'],
            PaymentMethod::CARD->value => ['name' => __('backend.payment_method_card'), 'color' => 'success'],
           /* PaymentMethod::BANK->value,
            PaymentMethod::CRYPTOCURRENCY->value,
            PaymentMethod::PAYPAL->value,
            PaymentMethod::WALLET->value,*/
        ];
    }
}

if (!function_exists('native_language_name')){
    function native_language_name() :string {
        return config('laravellocalization.supportedLocales.' . app()->getLocale() . '.native', app()->getLocale() === 'ar' ? 'العربية' : 'English');
    }
}

if (!function_exists('current_locale_flag')){
    function current_locale_flag() :string {
        return config('laravellocalization.supportedLocales.' . app()->getLocale() . '.flag', app()->getLocale() === 'ar' ? 'ae' : 'us');
    }
}

if (!function_exists('country_payment_method')){
    function country_payment_method() :array {
        return [
            'egp' => [
                PaymentMethod::CASH_ON_DELIVERY->value => __('backend.payment_method_cod'),
                PaymentMethod::CARD->value => __('backend.payment_method_card'),
//                PaymentMethod::BANK->value,
//                PaymentMethod::CRYPTOCURRENCY->value,
//                PaymentMethod::PAYPAL->value,
//                PaymentMethod::WALLET->value,
            ],
            'aed' => [
               // PaymentMethod::CARD->value => __('backend.payment_method_card'),
                PaymentMethod::CASH_ON_DELIVERY->value => __('backend.payment_method_cod'),
            ]
        ][Str::lower(active_currency()->currency)];
    }
}




