<?php

namespace App\Http\Controllers;

use App\Http\Resources\OrderResource;
use App\Http\Resources\TransactionResource;
use App\Http\Resources\UserAdressResource;
use App\Http\Resources\UserResource;
use App\Http\Resources\WishListResource;
use App\Models\City;
use App\Models\Province;
use App\Models\UserAdress;
use App\Models\WishList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ProfileController extends ApiController
{
    public function indexProvincesCities(){


        return $this->successResponse([
            'provinces' => Province::all() ,
            'cities' => City::all()
        ]);
    }

    public function StoreAddress(Request $request){
           $validator = Validator::make($request->all(), [
            'title' => 'required|string',
            'cellphone' => ['required', 'regex:/^09[0|1|2|3][0-9]{8}$/'],
            'postal_code' => ['required', 'regex:/^\d{5}[ -]?\d{5}$/'],
            'province_id' => 'required|integer',
            'city_id' => 'required|integer',
            'address' => 'required|string'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->messages(), 422);
        }

         $adress = UserAdress::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'cellphone' => $request->cellphone,
            'postal_code' => $request->postal_code,
            'province_id' => $request->province_id,
            'city_id' => $request->city_id,
            'address' => $request->address,
        ]);

        return $this->successResponse($adress, 201);

    }

    public function UpdateAddress(Request $request , UserAdress $adress){
            $validator = Validator::make($request->all(), [
            'title' => 'required|string',
            'cellphone' => ['required', 'regex:/^09[0|1|2|3][0-9]{8}$/'],
            'postal_code' => ['required', 'regex:/^\d{5}[ -]?\d{5}$/'],
            'province_id' => 'required|integer',
            'city_id' => 'required|integer',
            'address' => 'required|string'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->messages(), 422);
        }

         $adress->update([
            'title' => $request->title,
            'cellphone' => $request->cellphone,
            'postal_code' => $request->postal_code,
            'province_id' => $request->province_id,
            'city_id' => $request->city_id,
            'address' => $request->address,
        ]);

        return $this->successResponse($adress, 201);
    }

    public function indexAddress(){
        $adresses = Auth::user()->adresses()->get();
        return $this->successResponse(UserAdressResource::collection($adresses->load('province')->load('city')));
    }


       public function showAddress(UserAdress $adress){
        return $this->successResponse(new UserAdressResource($adress->load('province')->load('city')));
    }

    public function addToWishlist(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|integer|exists:products,id'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->messages(), 422);
        }

        $wishlist = WishList::where('user_id', Auth::id())->where('product_id', $request->product_id)->first();

        if($wishlist){
            return $this->errorResponse('محصول قبلا به لیست علاقه مندی ها اضافه شده بود', 500);
        }else {
            WishList::create([
                'user_id' => auth()->id(),
                'product_id' => $request->product_id
            ]);
        }

        return $this->successResponse('محصول به لیست علاقه مندی ها اضافه شد', 201);
    }

        public function removeFromWishlist(WishList $wishlist){
             $wishlist->delete();
            return $this->successResponse('محصول از لیست علاقه مندی ها حذف شد');
        }

        public function updateUser(Request $request)
    {
        $user = Auth::user();
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'cellphone' => ['required', 'regex:/^09[0|1|2|3][0-9]{8}$/', 'unique:users,cellphone,' . $user->id],
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->messages(), 422);
        }

        $user->update([
            'name' => $request->name,
            'cellphone' => $request->cellphone,
            'email' => $request->email,
        ]);

        return $this->successResponse(new UserResource($user));
    }

    public function indexWishlist(){
        // $user_id = Auth::id();
        // $wishlist = WishList::where('user_id' , $user_id)->get();
        $wishlist = Auth::user()->wishlist()->get();
        return $this->successResponse(WishListResource::collection($wishlist->load('product')));
    }

        public function orders(){
        $orders  = Auth::user()->orders()->latest()->paginate(5);

        return $this->successResponse([
            'orders' => OrderResource::collection($orders->load('address')->load('orderItems.product')),
            'links' => OrderResource::collection($orders)->response()->getData()->links,
            'meta' => OrderResource::collection($orders)->response()->getData()->meta
        ]);
    }


            public function transactions(){
        $transactions  = Auth::user()->transactions()->latest()->paginate(5);

        return $this->successResponse([
            'transactions' => TransactionResource::collection($transactions),
            'links' => TransactionResource::collection($transactions)->response()->getData()->links,
            'meta' => TransactionResource::collection($transactions)->response()->getData()->meta
        ]);
    }
}
