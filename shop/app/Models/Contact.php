<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $table = 'contact_section';
    protected $guarde = [];
    protected $fillable = [
        'name' ,
        'email' ,
        'subject' ,
        'body'
    ];
}
