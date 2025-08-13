<?php

namespace App\Http\Controllers;

use App\Http\Resources\CouponResource;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CouponController extends ApiController
{
    public function index(){
        $coupons = Coupon::all();
        return  $this->successResponse(CouponResource::collection($coupons),200);

    }

    public function show(Coupon $coupon){
        return $this->successResponse(new CouponResource($coupon) , 200);
    }

   public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|unique:coupons,code',
            'percentage' => 'required|integer',
            'expired_at' => 'required|date_format:Y/m/d H:i:s'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->messages(), 422);
        }

        $coupon = Coupon::create([
            'code' => $request->code,
            'percentage' => $request->percentage,
            'expired_at' => $request->expired_at
        ]);

        return $this->successResponse(new CouponResource($coupon), 201);
    }

    public function update(Request $request , Coupon $coupon){
         $validator = Validator::make($request->all(), [
            'code' => 'required|string|unique:coupons,code,' . $coupon->id,
            'percentage' => 'required|integer',
            'expired_at' => 'required|date_format:Y/m/d H:i:s'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->messages(), 422);
        }

        $coupon->update([
              'code' => $request->code,
            'percentage' => $request->percentage,
            'expired_at' => $request->expired_at
        ]);

        return $this->successResponse(new CouponResource($coupon), 201);
    }

    public function destroy(Coupon $coupon){
        $coupon->delete();
        return $this->successResponse(new CouponResource($coupon));
    }
}
