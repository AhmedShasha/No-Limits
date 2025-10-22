<?php

namespace App\Services\Payment\Gateway;

use App\Enums\PaymentStatus;
use App\Events\NewOrder;
use App\Models\Order;
use App\Models\Payment;
use App\Services\Payment\PaymentGatewayInterface;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymobGatewayV2 implements PaymentGatewayInterface
{
    const TRANSACTION_TYPE = 'TRANSACTION';
    const REFUND_TYPE = '_REFUND';

    private string $version;
    private string $url;
    private string $key;
    private string $clientSecret;
    private string $secret;
    private string $publicKey;
    private string $webhookSecret;
    private string $integrationId;
    private array $payload;
    private ?array $response;
    private string $currency;

    public function __construct($currency = 'EGP')
    {
        $this->version = config('services.gateways.paymob.default_version');

        $this->url = config("services.gateways.paymob.versions.{$this->version}.url");
        $this->key = config("services.gateways.paymob.versions.{$this->version}.key");
        $this->secret = config("services.gateways.paymob.versions.{$this->version}.secret");
        $this->publicKey = config("services.gateways.paymob.versions.{$this->version}.public_key");
        $this->integrationId = config("services.gateways.paymob.versions.{$this->version}.integration_id");
        $this->webhookSecret = config("services.gateways.paymob.versions.{$this->version}.webhook");

        $this->currency = strtoupper($currency);
    }

    public function process(Order $order) :array|null
    {
        try {

            $this->registerOrder($order)->getClientSecret();

            return is_null($this->response) || !isset($this->response['id']) ? null : ['url' => $this->getPaymentLink(), 'orderId' => $this->response['id']];

        }catch (Exception $exception){
            Log::error("Invalid Payment");

            Log::error($exception->getMessage());

            return null;
        }
    }

    private function registerOrder(Order $order) :self
    {
        $shippingDetails = $order->shippingAddress;

        $this->payload = [
            'amount'   => (int) (round($order->amount + $order->tax + $order->shipping_amount - $order->discount, 2) * 100),
            'currency' => $this->currency,
            'payment_methods' => [ (int) $this->integrationId ],
            'items' => [],
            'billing_data' => [
                'email'             => $order->orderable->email,
                'first_name'        => $order->orderable->name,
                'last_name'         => $order->orderable->name,
                'street'            => $shippingDetails['address1'] . $shippingDetails['address2'],
                'phone_number'      => $shippingDetails['phone'],
                'extra_description' => $shippingDetails['note'] ?? '',
                'city'              => $shippingDetails['city'],
                'country'           => $shippingDetails['country'],
                'apartment'         => '-',
                'building'          => '-',
                'floor'             => '-',
                'state'             => '-',
            ],
            // 'extras' => ['ee' => 22 ],
            'special_reference' => "ORD_{$order->id}",
            'expiration' => 3600,
            'notification_url' => 'https://nolimits-tec.com/egy/webhook',
            'redirection_url' => 'https://nolimits-tec.com/egy/callback/paymob'
        ];

        /*
        foreach ($order->items as $item){
            $baseProduct = $item->baseProduct();

            $this->payload['items'][] = [
                'name'         => sprintf('%s-%s', $baseProduct->name, $baseProduct->sku) ,
                'amount'       => (int) round($item->unit_price, 2) * 100,
                'description'  => strip_tags($baseProduct->description),
                'quantity'     => $item->quantity,
            ];
        }
        */

        return $this;
    }

    public function getPaymentLink(): string
    {
        return sprintf('https://accept.paymob.com/unifiedcheckout/?publicKey=%s&clientSecret=%s', $this->publicKey, $this->clientSecret);
    }

    private function getClientSecret(): void
    {
        try {
            $response = Http::baseUrl($this->url)->withHeaders([
                'Content-Type' => 'application/json',
                'Authorization' => 'Token ' . $this->secret
            ])->post('v1/intention/', $this->payload);

            $this->response = $response->json();

            if (!isset($this->response['client_secret'])){
                $this->response = null;
                return;
            }

            $this->clientSecret = $this->response['client_secret'];

            return;
        }catch (Exception $exception){
            Log::error($exception->getMessage());

            $this->response = null;

            return;
        }
    }

    public function callback(array $data) :bool
    {
        try {
            return strtolower($data['success']) === 'true';
        }catch (\Exception $exception){
            Log::error($exception->getMessage());
            return false;
        }
    }

    public function webhook(array $body, array $additional) :bool
    {
        try {
            DB::beginTransaction();

            $payload = $body['intention'];

            if (!$this->verifySignature($payload, $body['hmac']))
                return false;

            if (in_array($payload['status'], ['intended'])){

                $payment = Payment::query()
                    ->withWhereHas('order', fn($q) => $q->where('created_at', '>=', now()->subHours(2)))
                    ->where('payment_id', $payload['id'])
                    ->where('status', PaymentStatus::PENDING->value)
                    ->where('created_at', '>=', now()->subHours(2))
                    ->lockForUpdate()
                    ->first();

                if ($payment){

                    $isSuccessOperation = $body['transaction']['success'];

                    $payment->update([
                        'transaction_id' => $body['transaction']['id'],
                        'amount'         => $body['transaction']['amount_cents'],
                        'invoice_url'    => $body['transaction']['receipt'],
                        'invoice_id'     => $body['transaction']['receipt'],
                        'status'         => $isSuccessOperation ? PaymentStatus::PAID->value : PaymentStatus::FAILED->value
                    ]);

                    DB::commit();

                    if ($isSuccessOperation){
                        event(new NewOrder($payment->order));
                    }

                    return true;
                }
            }

            return false;
        }catch (\Exception $exception){
            Log::error($exception->getMessage());

            DB::rollBack();

            return false;
        }

    }

    private function verifySignature($payload, $actual): bool
    {
        return true;

        $payloadString = sprintf('%s%s%s%s%s%s%s%s%s%s%s%s%s%s%s%s%s%s%s%s',
            $payload['amount_cents'],
            $payload['created_at'],
            $payload['currency'],
            $payload['error_occured'] ? 'true' : 'false',
            $payload['has_parent_transaction'] ? 'true' : 'false',
            $payload['id'],
            $payload['integration_id'],
            $payload['is_3d_secure']  ? 'true' : 'false',
            $payload['is_auth']  ? 'true' : 'false',
            $payload['is_capture']  ? 'true' : 'false',
            $payload['is_refunded']  ? 'true' : 'false',
            $payload['is_standalone_payment']  ? 'true' : 'false',
            $payload['is_voided'] ? 'true' : 'false',
            $payload['order']['id'],
            $payload['owner'],
            $payload['pending'] ? 'true' : 'false',
            $payload['source_data']['pan'],
            $payload['source_data']['sub_type'],
            $payload['source_data']['type'],
            $payload['success'] ? 'true' : 'false');

        $expected = hash_hmac('sha512', $payloadString, $this->webhookSecret);

        return hash_equals($expected, $actual);
    }

    /*

    {
  "paymob_request_id": null,
  "intention": {
    "id": "pi_test_01ebeb1982f043a2bf40fbfb6430a355",
    "intention_detail": {
      "amount": 6098772,
      "items": [],
      "currency": "EGP",
      "billing_data": {
        "apartment": "-",
        "floor": "-",
        "first_name": "Hatem",
        "last_name": "Hatem",
        "street": "Cairo - Egyptsssssss",
        "building": "-",
        "phone_number": "0616002269",
        "shipping_method": "",
        "city": "Cairo",
        "country": "Egypt",
        "state": "-",
        "email": "hatemelsheref99@gmail.com",
        "postal_code": ""
      }
    },
    "client_secret": "egy_csk_test_d28239806c6df0dda68de39dfad9fed9",
    "payment_methods": [
      {
        "integration_id": 3906503,
        "alias": null,
        "name": "card",
        "method_type": "online",
        "currency": "EGP",
        "live": false,
        "use_cvc_with_moto": false
      }
    ],
    "special_reference": "ORD_302",
    "extras": {
      "creation_extras": null,
      "confirmation_extras": null
    },
    "confirmed": false,
    "status": "intended",
    "created": "2025-01-23T02:23:03.510813",
    "card_detail": null,
    "card_tokens": [],
    "object": "paymentintention"
  },
  "hmac": "b97c15497c1cf9283a46503815ff888215d5e3a7da6c4683c704585b396191e632850df78a4bb353123a8dc7460dedc7e00f12ff8e183b6ce3ab3b61d8a18c81",
  "transaction": {
    "amount_cents": 6098772,
    "created_at": "2025-01-23T02:23:13.102874",
    "currency": "EGP",
    "error_occured": false,
    "has_parent_transaction": false,
    "id": 257171398,
    "integration_id": 3906503,
    "is_3d_secure": true,
    "is_auth": false,
    "is_capture": false,
    "is_refunded": false,
    "is_standalone_payment": true,
    "is_voided": false,
    "order": {
      "id": 288347871
    },
    "owner": 1426761,
    "pending": false,
    "source_data": {
      "pan": "2346",
      "sub_type": "MasterCard",
      "type": "card"
    },
    "success": true,
    "receipt": "502300191439",
    "discount_details": [],
    "accept_fees": 0,
    "shopify_data": null
  }
}

    */
}
