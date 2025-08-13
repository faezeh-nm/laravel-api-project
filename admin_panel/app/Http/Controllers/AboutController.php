<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AboutController extends ApiController
{
    public function show(){
        $about_section = About::firstOrFail();

        return $this->successResponse($about_section , 200);

    }

    public function update(About $about , Request $request){

        $validator = Validator::make( $request->all() , [
            'title' => 'required|string' ,
            'body' => 'required|string' ,
            'link' => 'required|string'
        ]);

        if($validator->fails()){
            return $this->errorResponse($validator->messages(),400);
        }

        $about = $about->update([

            'title' =>$request->title ,
            'body' =>$request->body ,
            'link' => $request->link

        ]);

        return $this->successResponse($about ,200);
    }
}
