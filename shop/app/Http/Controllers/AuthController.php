<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Ghasedak\GhasedakApi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends ApiController
{
public function login(Request $request){

 $validator = Validator::make($request->all(), [
            'cellphone' => ['required', 'regex:/^09[0|1|2|3][0-9]{8}$/']
            //091 for Hamrahe-Aval Operator
            //092 for Rightel Operator
            //093 | 090 for Irancel Oprator
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->messages(), 422);
        }

        $user = User::where('cellphone' , $request->cellphone)->first();
        $OTPCode = mt_rand(100000, 999999);
        $loginToken = Hash::make('DCDCojncd@cdjn%!!ghnjrgtn&&');

       if($user){
        $user->update([

             'otp' => $OTPCode,
                'login_token' => $loginToken

        ]);
       }
       else{

        $user=User::create([
            'cellphone' => $request->cellphone,
            'otp' => $OTPCode,
            'login_token' => $loginToken
        ]);
       }
    //    $api = new GhasedakApi(env('GHASEDAKAPI_KEY'));
    //      $api->Verify(
    //         $request->cellphone,
    //     1,
    //     "otp",
    //     $OTPCode

    //     );
        return $this->successResponse(['login_token' => $loginToken]);

}

public function checkOtp(Request $request){

 $validator = Validator::make($request->all(), [
            'otp' => 'required|digits:6',
            'login_token' => 'required|string'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->messages(), 422);
        }

        $user = User::where('login_token', $request->login_token)->first();

        if($user && $user->otp == $request->otp){
            $token = $user->createToken('myApp')->plainTextToken;

            return $this->successResponse([
                'user' => new UserResource($user),
                'token' => $token
            ]);

        }else {
            return $this->errorResponse(['otp' => ['کد ورود نادرست است']], 422);
        }

    }

    public function me(){
        $user = Auth::user();
        return $this->successResponse(new UserResource($user));
    }

      public function resendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'login_token' => 'required|string'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->messages(), 422);
        }

        $user = User::where('login_token', $request->login_token)->first();
        $OTPCode = mt_rand(100000, 999999);
        $loginToken = Hash::make('DCDCojncd@cdjn%!!ghnjrgtn&&');

        if ($user) {
            $user->update([
                'otp' => $OTPCode,
                'login_token' => $loginToken
            ]);
        } else {
            return $this->errorResponse(['login_token' => ['مقدار login token معتبر نیست']], 422);
        }

        // $api = new GhasedakApi(env('GHASEDAK_SMS_API_KEY'));
        // $api->Verify($request->cellphone, 1, "otp", $OTPCode);

        return $this->successResponse(['login_token' => $loginToken]);
    }

      public function logout()
    {
        auth()->user()->tokens()->delete();
        return $this->successResponse('logged out');
    }

}
