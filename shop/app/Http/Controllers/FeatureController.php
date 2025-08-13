<?php

namespace App\Http\Controllers;

use App\Models\Feature;
use Illuminate\Http\Request;

class FeatureController extends ApiController
{
    public function index(){

        $features = Feature::all();
        return $this->successResponse($features , 200);
    }
}
