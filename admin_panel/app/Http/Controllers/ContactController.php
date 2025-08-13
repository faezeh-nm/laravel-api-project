<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends ApiController
{
    public function index(){

        $contacts = Contact::all();
        return $this->successResponse($contacts);

    }

    public function show(Contact $contact){

        return $this->successResponse($contact);
    }

    public function destroy(Contact $contact){
        $contact->delete();
        return $this->successResponse('your contact is dropped successfully');
    }
}
