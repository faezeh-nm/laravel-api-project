<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContactController extends ApiController
{
    public function store(Request $request){
        $validator = Validator::make($request->all(),[
            'name' => 'required|string',
            'email' => 'required|email',
            'subject' => 'required',
            'body' => 'required'
        ]);

        if($validator->fails()){
            return $this->errorResponse($validator->messages(),400);
        }

        $contact = Contact::create([

            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'body' => $request->body
        ]);

        return $this->successResponse($contact);
    }


}
