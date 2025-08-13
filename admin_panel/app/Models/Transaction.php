<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use SoftDeletes;
    protected $table = 'transactions';
    protected $guarded = [];

    public function scopeGetData($query ,$month, $status){
        $verta = verta()->startMonth()->subMonths($month - 1);
        return $query->where('created_at', '>', $verta->toCarbon())
            ->where('status', $status)->get();
    }
}
