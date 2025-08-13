<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserAdress extends Model
{
    use SoftDeletes;
    protected $table ='user_adresses';
    protected $guarded = [];
}
