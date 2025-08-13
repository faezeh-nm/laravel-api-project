<?php

namespace App\Http\Controllers;

use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends ApiController
{
    public function index(){
             $orders  = Order::latest()->paginate(5);

        return $this->successResponse([
            'orders' => OrderResource::collection($orders->load('address')->load('orderItems.product')),
            'links' => OrderResource::collection($orders)->response()->getData()->links,
            'meta' => OrderResource::collection($orders)->response()->getData()->meta
        ]);
    }
}
