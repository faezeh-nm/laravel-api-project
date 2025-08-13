<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends ApiController
{
    public static function create($request , $coupon , $amounts , $trackId){


        DB::beginTransaction();

            $order = Order::create([
            'user_id' => Auth::id(),
            'address_id' => $request->address_id,
            'total_amount' => $amounts['totalAmount'],
            'coupon_amount' => $amounts['couponAmount'],
            'paying_amount' => $amounts['payingAmount'],
            'coupon_id' => $coupon == null ? null : $coupon->id
        ]);

                foreach ($request->cart as $OrderItem) {
            $product = Product::findOrFail($OrderItem['id']);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'price' => $product->is_sale ? $product->sale_price : $product->price,
                'quantity' => $OrderItem['qty'],
                'subtotal' => $product->is_sale ? ($product->sale_price * $OrderItem['qty']) : ($product->price * $OrderItem['qty'])
            ]);
        }

            Transaction::create([
            'user_id' => Auth::id(),
            'order_id' => $order->id,
            'amount' => $amounts['payingAmount'],
            'track_id' => $trackId
        ]);

        DB::commit();
    }

    public static function update($trackId , $result){
        $transaction = Transaction::where('track_id', $trackId)->firstOrFail();
        $transaction->update([
            'status' => 1
        ]);

        $order = Order::findOrFail($transaction->order_id);
        $order->update([
            'status' => 1,
            'payment_status' => 1
        ]);

        foreach (OrderItem::where('order_id', $order->id)->get() as $item) {
            $product = Product::find($item->product_id);
            $product->update([
                'quantity' => ($product->quantity -  $item->quantity)
        ]);
        }

        DB::commit();
    }
}
