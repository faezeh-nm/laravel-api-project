<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Footer extends Model
{
    protected $table = 'footer_section';
    protected $fillable = [
       'contact_address' ,
       'contact_phone',
        'contact_email' ,
        'title' ,
        'body' ,
        'work_days' ,
        'work_hour_from' ,
        'work_hour_to' ,
        'telegram_link' ,
        'whatsapp_link' ,
        'instagram_link' ,
        'youtube_link' ,
        'copyright'
    ];
}
