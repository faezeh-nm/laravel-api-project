<?php

namespace App\Http\Controllers;

use App\Models\Footer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FooterController extends ApiController
{
    public function show(){

        $footer = Footer::firstOrFail();
        return $this->successResponse($footer);
    }

    public function update(Footer $footer , Request $request){

        $validator = Validator::make($request->all(), [
            'contact_address' => 'required|string',
            'contact_phone' => 'required|string',
            'contact_email' => 'required|string',
            'title' => 'required|string',
            'body' => 'required|string',
            'work_days' => 'required|string',
            'work_hour_from' => 'required|string',
            'work_hour_to' => 'required|string',
            'telegram_link' => 'string|nullable',
            'whatsapp_link' => 'string|nullable',
            'instagram_link' => 'string|nullable',
            'youtube_link' => 'string|nullable',
            'copyright' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->messages(), 422);
        }


        $footer->update([
            'contact_address' =>  $request->contact_address,
            'contact_phone' =>  $request->contact_phone,
            'contact_email' =>  $request->contact_email,
            'title' =>  $request->title,
            'body' =>  $request->body,
            'work_days' =>  $request->work_days,
            'work_hour_from' =>  $request->work_hour_from,
            'work_hour_to' =>  $request->work_hour_to,
            'telegram_link' =>  $request->telegram_link,
            'whatsapp_link' =>  $request->whatsapp_link,
            'instagram_link' =>  $request->instagram_link,
            'youtube_link' =>  $request->youtube_link,
            'copyright' =>  $request->copyright
        ]);

        return $this->successResponse($footer);



    }
}




