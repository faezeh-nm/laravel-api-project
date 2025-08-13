<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\FeatureController;
use App\Http\Controllers\FooterController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function () {


//sliders-----------------------------------------------------------------------------------------------------------------------------------------------------------


Route::prefix('sliders')->group(function(){
    Route::post('/' , [SliderController::class , 'store']);
    Route::get('/' , [SliderController::class , 'index']);
    Route::get('/{slider}' , [SliderController::class , 'show']);
    Route::put('/{slider}' , [SliderController::class , 'update']);
    Route::delete('/{slider}' , [SliderController::class , 'destroy']);
});


//features--------------------------------------------------------------------------------------------------------------------------------------------------------


// Route::prefix('features')->group(function(){
//     Route::post('/' , [FeatureController::class , 'store']);
//     Route::get('/' , [FeatureController::class , 'index']);
//     Route::get('/{feature}' , [FeatureController::class , 'show']);
//     Route::put('/{feature}' , [FeatureController::class , 'update']);
//     Route::delete('/{feature}' , [FeatureController::class , 'destroy']);
// });

Route::apiResource('features' , FeatureController::class);

//about-section----------------------------------------------------------------------------------------------------------------------------------------------------

Route::prefix('about-section')->group(function(){
    Route::get('/' , [AboutController::class , 'show']);
    Route::put('/{about}' , [AboutController::class , 'update']);

});


//contact-section----------------------------------------------------------------------------------------------------------------------------------------------------


Route::prefix('contact-section')->group(function(){
    Route::get('/' , [ContactController::class , 'index']);
    Route::get('/{contact}' , [ContactController::class , 'show']);
    Route::delete('/{contact}' , [ContactController::class , 'destroy']);

});


//footer-section----------------------------------------------------------------------------------------------------------------------------------------------------


Route::prefix('footer-section')->group(function(){
    Route::get('/' , [FooterController::class , 'show']);
    Route::put('/{footer}' , [FooterController::class , 'update']);

});


//category----------------------------------------------------------------------------------------------------------------------------------------------------

Route::apiResource('categories' , CategoryController::class)->middleware('can:admin');

//products----------------------------------------------------------------------------------------------------------------

Route::apiResource('products' , ProductController::class);

//coupons----------------------------------------------------------------------------------------------------------------

Route::apiResource('coupons' , CouponController::class);

//orders----------------------------------------------------------------------------------------------------------------

Route::get('orders' , [OrderController::class , 'index']);

//transactions----------------------------------------------------------------------------------------------------------------

Route::get('transactions' , [TransactionController::class , 'index']);
Route::get('transactions/chart' , [TransactionController::class , 'chart']);

//users----------------------------------------------------------------------------------------------------------------

Route::apiResource('users', UserController::class);

//Auth----------------------------------------------------------------------------------------------------------------


Route::post('/auth/logout', [AuthController::class, 'logout']);

Route::apiResource('roles', RoleController::class);

});

Route::post('/auth/login', [AuthController::class, 'login']);
