<?php

namespace App\Http\Controllers;

use App\Services\Payment\Gateway\PaymobGateway;
use App\Services\Payment\Gateway\PaymobGatewayV2;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    private function gateway($name) :string|null
    {
        return match (Str::lower($name)){
            'paymob' => PaymobGatewayV2::class,
            default  => null
        };
    }

    //NEW-23-1-2025=https://nolimits-tec.com/egy/callback/paymob?id=257169438&pending=false&amount_cents=2279886&success=true&is_auth=false&is_capture=false&is_standalone_payment=true&is_voided=false&is_refunded=false&is_3d_secure=true&integration_id=3906503&profile_id=819810&has_parent_transaction=false&order=288345795&created_at=2025-01-23T02%3A08%3A03.933604&currency=EGP&merchant_commission=0&discount_details=%5B%5D&is_void=false&is_refund=false&error_occured=false&refunded_amount_cents=0&captured_amount=0&updated_at=2025-01-23T02%3A08%3A24.126557&is_settled=false&bill_balanced=false&is_bill=false&owner=1426761&merchant_order_id=ORD_296&data.message=Approved&source_data.type=card&source_data.pan=2346&source_data.sub_type=MasterCard&acq_response_code=00&txn_response_code=APPROVED&hmac=3943db3061111ad8856d90169dfba83a2b230641535496338f551b4f576bad95f9f33a3e9b13a6e5384133fa9921f9cd83d0f9610d7768183dadd77ab106db3a
    //https://nolimits-tec.com/egy/callback/paymob?id=120460094&pending=false&amount_cents=29312000&success=true&is_auth=false&is_capture=false&is_standalone_payment=true&is_voided=false&is_refunded=false&is_3d_secure=true&integration_id=3384758&profile_id=693620&has_parent_transaction=false&order=137794750&created_at=2023-07-22T00%3A23%3A03.171471&currency=EGP&merchant_commission=0&discount_details=%5B%5D&is_void=false&is_refund=false&error_occured=false&refunded_amount_cents=0&captured_amount=0&updated_at=2023-07-22T00%3A23%3A27.332554&is_settled=false&bill_balanced=false&is_bill=false&owner=1180262&merchant_order_id=240&data.message=Approved&source_data.type=card&source_data.pan=2346&source_data.sub_type=MasterCard&acq_response_code=00&txn_response_code=APPROVED&hmac=e5498c299a86af70cd25558e5f723951e77d21703d1b68974765ce0129e3101b532a368766523a3cbe77c065d0b556b4f4a68b01602c24ce6a9e8e71d630bd6c
    public function callback(Request $request, $gateway = null)
    {
        $provider = $this->gateway($gateway);

        if (is_null($provider))
            abort(403);

        $gateway = new $provider;

        $status = $gateway->callback($request->all());

        return $status
            ? redirect()->route('account')->with('success', __('frontend.success_operation'))
            : redirect()->route('account')->with('error', __('frontend.failed_operation'));

    }


    public function webhook(Request $request)
    {
        try {
            $provider = $this->gateway('paymob');

            if (is_null($provider))
                return response()->json(['message' => 'invalid operation!'], 400);

            $gateway = new $provider;

            $payload = file_get_contents('php://input');

            $data = json_decode($payload, true);

            $status = $gateway->webhook($data, $request->query()) ? 200 : 400;

            return response()->json(['message' => 'webhook processed!'], $status);

        }catch (Exception $exception){
            Log::error("Webhook error");

            Log::error($exception->getMessage());

            return response()->json(['message' => 'invalid operation!'], 400);
        }
    }

}
