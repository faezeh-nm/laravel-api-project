<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;
    protected $table = 'orders';
    protected $guarded = [];

    public function products(){
        return $this->belongsToMany(Product::class , 'order_items');
    }

    public function address(){
        return $this->belongsTo(UserAdress::class);
    }

    public function orderItems(){
        return $this->hasMany(OrderItem::class);
    }
}
