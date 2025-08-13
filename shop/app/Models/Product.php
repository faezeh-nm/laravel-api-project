<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model

{

    use SoftDeletes;
    protected $table = 'products';
    protected $guarded = [];
    protected $appends = ['is_sale'];

    public function getStatusAttribute($status){
        switch($status){
        case '0' :
            $status = 'غیر فعال';
            break;

            case '1' :
            $status = ' فعال';
            break;

        }

        return $status;
    }
    public function getIsSaleAttribute(){
       return $this->quantity > 0 && $this->sale_price !== 0 && $this->sale_price !== null && $this->date_on_sale_from < Carbon::now() && $this->date_on_sale_to > Carbon::now() ? true : false;
    }

    public function category(){

        return $this->belongsTo(Category::class);
    }

    public function scopeSearch($query){
        $search = request()->search;
        if(request()->has('search') && trim($search) !=''){
             $query->where('name' , 'LIKE' , '%' . trim($search) . '%')->orWhere('description' , 'LIKE' , '%' . trim($search) . '%');
        }
    }

    public function scopeFilter($query){

        if(request()->has('category')){
            $query->where('category_id' , 'LIKE' , request()->category);
        }

         if(request()->has('sortBy')){
            switch(request()->sortBy){
                case 'max':
                $query->orderBy('price', 'desc');
                break;

                case 'min':
                $query->orderBy('price', 'asc');
                break;

                case 'sale':
                $query->where('sale_price', '!=' , 0 )->where('date_on_sale_from' ,'<' , Carbon::now())->where('date_on_sale_to' , '>' , Carbon::now());
                break;

                case 'bestseller':
                    $orders = Order::where('payment_status', 1)->with('products')->get();


                    $productIds = [];
                    foreach($orders as $order) {
                        foreach($order->products as $product){
                            if($product->getRawOriginal('status') == 1) {
                                array_push($productIds, $product->id);
                            }
                        }
                    }

                    // dd($productIds, array_count_values($productIds), array_keys(array_count_values($productIds)));
                    $query->whereIn('id', array_keys(array_count_values($productIds)));
                break;

            default;
            $query;
            break;

            }
        }

    }

    public function images(){
        return $this->hasMany(ProductImage::class);
    }


}
