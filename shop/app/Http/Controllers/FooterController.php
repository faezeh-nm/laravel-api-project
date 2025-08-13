<?php

namespace App\Http\Controllers;

use App\Models\Footer;
use Illuminate\Http\Request;

class FooterController extends ApiController
{
    public function show(){
        $item = Footer::firstOrFail();
        return $this->successResponse($item);
    }
}
