<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends ApiController
{
    public function show(){
        $about_section = About::firstOrFail();

        return $this->successResponse($about_section , 200);

    }
}
