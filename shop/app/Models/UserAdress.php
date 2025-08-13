<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserAdress extends Model
{
    use SoftDeletes;
    protected $table ='user_adresses';
    protected $guarded = [];

     public function province(){
         return $this->belongsTo(Province::class);
    }
        public function city(){
         return $this->belongsTo(City::class);
    }


}
