<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PaymentController extends ApiController
{
    public function checkCoupon(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->messages(), 422);
        }

        $coupon = Coupon::where('code', $request->code)->where('expired_at', '>', Carbon::now())->first();

        if($coupon == null) {
            return $this->errorResponse(['code' => ['کد تخفیف وارد شده وجود ندارد']], 422);
        }

        $order = Order::where('user_id', Auth::id())->where('coupon_id', $coupon->id)->where('payment_status', 1)->exists();
        if ($order) {
            return $this->errorResponse(['code' => ['شما قبلا از این کد تخفیف استفاده کرده اید']], 422);
        }

        return $this->successResponse([
            'percentage' => $coupon->percentage
        ]);
    }

    public function send(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cart' => 'required',
            'cart.*.id' => 'required|integer',
            'cart.*.qty' => 'required|integer',
            'address_id' => 'required|integer|exists:user_adresses,id',
            'coupon_code' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->messages(), 422);
        }

        $totalAmount = 0;
        foreach ($request->cart as $orderItem) {
            $product = Product::findOrFail($orderItem['id']);

            if ($product->quantity < $orderItem['qty']) {
                return $this->errorResponse(['error' => ['تعداد محصول وارد شده اشتباه است']], 422);
            }
            $totalAmount += $product->is_sale ? $product->sale_price * $orderItem['qty'] : $product->price * $orderItem['qty'];
        }

        $couponAmount = 0;
        $coupon = null;
        if ($request->coupon_code) {

            $coupon = Coupon::where('code', $request->coupon_code)->where('expired_at', '>', Carbon::now())->first();
            if ($coupon == null) {
                return $this->errorResponse(['code' => ['کد تخفیف وارد شده وجود ندارد']], 422);
            }

            $order = Order::where('user_id', Auth::id())->where('coupon_id', $coupon->id)->where('payment_status', 1)->exists();
            if ($order) {
                return $this->errorResponse(['code' => ['شما قبلا از این کد تخفیف استفاده کرده اید']], 422);
            }

            $couponAmount = ($totalAmount * $coupon->percentage) / 100;
        }

        $payingAmount = $totalAmount - $couponAmount;

        $amounts = [
            'totalAmount' => $totalAmount,
            'couponAmount' => $couponAmount,
            'payingAmount' => $payingAmount,
        ];

        $merchant = env('ZIBAL_IR_API_KEY');
        $amount = $payingAmount ;
        $mobile = "شماره موبایل";
        $description = "توضیحات";
        $callbackUrl = env('ZIBAL_IR_CALLBACK_URL');
        $result = $this->sendRequest($merchant, $amount, $callbackUrl, $mobile, $description);

        $result = json_decode($result);


        if ($result->result == 100) {
            OrderController::create($request , $coupon , $amounts ,$result->trackId);
            $go = "https://gateway.zibal.ir/start/$result->trackId";
            return $this->successResponse([
                'url' => $go
            ]);
        }
        else {
            return $this->errorResponse('تراکنش با خطا مواجه شد', 422);
        }}

 public function verify(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'trackId' => 'required',
            'success' => 'required|integer'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->messages(), 422);
        }

         $merchant = env('ZIBAL_IR_API_KEY');
        $trackId = $request->trackId;
        $result = json_decode($this->verifyRequest($merchant, $trackId));
        // return $result;

        if (isset($result->result)) {
            if ($result->result == 201) {

                OrderController::update($trackId , $result);
                return $this->successResponse([
                    'status' => true,

                ]);

            } else {
               return $this->errorResponse(['error' => [$result->errorMessage]], 500);
            }
        } else {
            return $this->errorResponse(['error' => ['تراکنش با خطا مواجه شد']], 500);
        }
    }
        public function sendRequest($merchant, $amount, $callbackUrl, $mobile = null, $description = null)
    {
        return $this->curl_post('https://gateway.zibal.ir/v1/request', [
            'merchant'     => $merchant,
            'amount'       => $amount,
            'callbackUrl'  => $callbackUrl,
            'mobile'       => $mobile,
            'description'  => $description,
        ]);
    }


    function verifyRequest($merchant, $trackId)
    {
        return $this->curl_post('https://gateway.zibal.ir/verify', [
            'merchant' => $merchant,
            'trackId'  => $trackId,
        ]);
    }

      public function curl_post($url, $params)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
        ]);
        $res = curl_exec($ch);
        curl_close($ch);

        return $res;
    }




}

