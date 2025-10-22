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
use Illuminate\Support\Str;

class PaymobGateway implements PaymentGatewayInterface
{
    const TRANSACTION_TYPE = 'TRANSACTION';
    const REFUND_TYPE = '_REFUND';

    private string $key;
    private string $url;
    private string $integrationId;
    private string $webhookSecret;
    private string $frameId;
    public function __construct($currency = null)
    {
        $this->url = config('services.gateways.paymob.url');
        $this->key = config('services.gateways.paymob.key');
        $this->integrationId = config('services.gateways.paymob.id');
        $this->frameId = config('services.gateways.paymob.iframe');
        $this->webhookSecret = config('services.gateways.paymob.webhook_secret');
    }

    public function process(Order $order) :array|null
    {
        try {
            $token = $this->authenticate()->registerOrder($order)->paymentKey();

            return is_null($token) ? null : ['url' => $this->prepareIframe($token), 'orderId' => $this->orderData['id']];

        }catch (Exception $exception){
            Log::error("Invalid Payment");

            Log::error($exception->getMessage());

            return null;
        }
    }

    private function authenticate() :self
    {
        $response = Http::baseUrl($this->url)->withHeaders(['Content-Type' => 'application/json'])
            ->post('api/auth/tokens', ['api_key' => $this->key]);

        $this->authToken = $response->json('token');

        return $this;
    }

    private function registerOrder(Order $order) :self
    {
        if (!$this->authToken) throw new Exception("Invalid payment token {{$this->authToken}} step 2");

        $shippingDetails = $order->shippingAddress;
        $orderDetails = [
            'auth_token'        => $this->authToken,
            'delivery_needed'   => false,
            'amount_cents'      => (int) round($order->amount + $order->tax + $order->shipping_amount - $order->discount, 2) * 100,
            'currency'          => Str::upper($order->currency->currency),
            'merchant_order_id' => $order->id,
            'items'             => [],
            'shipping_data'     => [
                'email'             => $order->orderable->email,
                'first_name'        => $order->orderable->name,
                'last_name'         => $order->orderable->name,
                'street'            => $shippingDetails['address1'] . $shippingDetails['address2'],
                'phone_number'      => $shippingDetails['phone'],
                'extra_description' => $shippingDetails['note'] ?? '',
                'city'              => $shippingDetails['city'],
                'country'           => $shippingDetails['country'],
            ]
        ];

        foreach ($order->items as $item){
            $baseProduct = $item->baseProduct();

            $orderDetails['items'][] = [
                'name'         => sprintf('%s-%s', $baseProduct->name, $baseProduct->sku) ,
                'amount_cents' => (int) round($item->unit_price, 2) * 100,
                'description'  => strip_tags($baseProduct->description),
                'quantity'     => $item->quantity,
            ];
        }


        $response = Http::baseUrl($this->url)->withHeaders(['Content-Type' => 'application/json'])
            ->post('api/ecommerce/orders', $orderDetails);


        $this->orderData = $response->json();

        return $this;
    }

    private function paymentKey() :string|null
    {
        if (!(isset($this->orderData) && is_array($this->orderData) && isset($this->orderData['id']))){
            Log::error('order data is: ');

            Log::error($this->orderData);

            throw new Exception("Invalid payment order step 3");
        }

        $response = Http::baseUrl($this->url)->withHeaders(['Content-Type' => 'application/json'])
            ->post('api/acceptance/payment_keys', [
                'auth_token'   => $this->authToken,
                'amount_cents' => $this->orderData['amount_cents'],
                'expiration'   => 3600,
                'order_id'     => $this->orderData['id'],
                'billing_data' => [
                    'first_name'   => $this->orderData['shipping_data']['first_name'],
                    'last_name'    => $this->orderData['shipping_data']['last_name'],
                    'email'        => $this->orderData['shipping_data']['email'],
                    'phone_number' => $this->orderData['shipping_data']['phone_number'],
                    'country'      => $this->orderData['shipping_data']['country'],
                    'city'         => $this->orderData['shipping_data']['city'],
                    'street'       => $this->orderData['shipping_data']['street'],
                    'building'     => $this->orderData['shipping_data']['street'],
                    'floor'        => $this->orderData['shipping_data']['street'],
                    'apartment'    => $this->orderData['shipping_data']['street'],
                ],
                'currency' => $this->orderData['currency'],
                'integration_id' => $this->integrationId,
                'lock_order_when_paid' => true
            ]);

        return $response->json('token');
    }

    private function prepareIframe($token) :string
    {
        return sprintf('https://accept.paymobsolutions.com/api/acceptance/iframes/%s?payment_token=%s',
            $this->frameId, $token);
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

            $payload = $body['obj'];

            if (!$this->verifySignature($payload, $additional['hmac']))
                return false;

            if (in_array($body['type'], [self::TRANSACTION_TYPE, self::REFUND_TYPE])){

                $payment = Payment::query()
                    ->withWhereHas('order', fn($q) => $q->where('created_at', '>=', now()->subHours(2)))
                    ->where('payment_id', $payload['order']['id'])
                    ->where('status', PaymentStatus::PENDING->value)
                    ->where('created_at', '>=', now()->subHours(2))
                    ->lockForUpdate()
                    ->first();


                if ($payment){

                    $isSuccessOperation = $payload['success'];

                    $payment->update([
                        'transaction_id' => $payload['data']['migs_transaction']['id'],
                        'amount'         => $payload['data']['migs_transaction']['amount'],
                        'invoice_url'    => $payload['order']['order_url'],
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

}
