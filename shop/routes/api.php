<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\FeatureController;
use App\Http\Controllers\FooterController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SliderController;
use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/sliders' , [SliderController::class , 'index']);

//features------------------------------------------------------------------------------------------------------------------------------------------------

Route::get('/features' , [FeatureController::class , 'index']);

//section------------------------------------------------------------------------------------------------------------------------------------------------

Route::get('/about-section' , [AboutController::class , 'show']);
Route::post('/contact-section' , [ContactController::class , 'store']);
Route::get('/footer-section' , [FooterController::class , 'show']);

//categories------------------------------------------------------------------------------------------------------------------------------------------------

Route::get('/categories' , [CategoryController::class , 'index']);

//products------------------------------------------------------------------------------------------------------------------------------------------------

Route::get('/products' , [ProductController::class , 'index']);
Route::get('/products/random' , [ProductController::class , 'randomProduct']);
Route::get('/products/tabs' , [ProductController::class , 'productTabs']);
Route::get('/products/{product:slug}' , [ProductController::class , 'show']);
Route::get('/menu' , [ProductController::class , 'menu']);


Route::post('/auth/login' , [AuthController::class , 'login']);
Route::post('/auth/check-otp' , [AuthController::class , 'checkOtp']);
Route::post('/auth/resend-otp' , [AuthController::class , 'resendOtp']);
Route::get('/auth/me' , [AuthController::class , 'me'])->middleware('auth:sanctum');
Route::post('/auth/logout' , [AuthController::class , 'logout'])->middleware('auth:sanctum');


Route::prefix('profile')->middleware('auth:sanctum')->group(function() {
    Route::get('/provinces-cities', [ProfileController::class, 'indexProvincesCities']);
    Route::post('/addresses', [ProfileController::class, 'StoreAddress']);
    Route::put('/addresses/{adress}', [ProfileController::class, 'UpdateAddress']);
    Route::get('/addresses', [ProfileController::class, 'indexAddress']);
    Route::get('/addresses/{adress}', [ProfileController::class, 'showAddress']);
    Route::get('/wishlist', [ProfileController::class, 'indexWishlist']);
    Route::get('/add-to-wishlist', [ProfileController::class, 'addToWishlist']);
    Route::get('/remove-from-wishlist/{wishlist}', [ProfileController::class, 'removeFromWishlist']);

    Route::put('/users', [ProfileController::class, 'updateUser']);

    Route::get('/orders', [ProfileController::class, 'orders']);
    Route::get('/transactions', [ProfileController::class, 'transactions']);
});

Route::middleware('auth:sanctum')->group(function() {
    Route::post('/check-coupon', [PaymentController::class, 'checkCoupon']);
    Route::post('/payment/send', [PaymentController::class, 'send']);
    Route::post('/payment/verify', [PaymentController::class, 'verify']);
});

