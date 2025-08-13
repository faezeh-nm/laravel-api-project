<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends ApiController
{
    public function login(Request $request){
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:5',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->messages(), 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return $this->errorResponse(['user' => ['کاربری با این ایمیل یافت نشد']], 422);
        }

        if(!Hash::check($request->password, $user->password)){
            return $this->errorResponse(['password' => ['پسورد اشتباه است']], 422);
        }

        $token = $user->createToken('myApp', ['admin'])->plainTextToken;

        return $this->successResponse([
            'user' => new UserResource($user),
            'token' => $token
        ]);
    }

    public function logout(){
       Auth::user()->tokens()->delete();
        return $this->successResponse('logged out');

    }
}
