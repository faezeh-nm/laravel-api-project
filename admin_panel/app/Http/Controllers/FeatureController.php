<?php

namespace App\Http\Controllers;

use App\Http\Resources\FeatureResource;
use App\Models\Feature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FeatureController extends ApiController
{
    public function store(Request $request){

        $validator = Validator::make($request->all() , [
            'title' => 'required|string',
            'body' => 'required|string',
            'icon' => 'required|string',
        ]);

        if($validator->fails()){
            return $this->errorResponse($validator->messages(),400);
        }

        $feature = Feature::create([
            'title' => $request->title ,
            'body' => $request->body ,
            'icon' => $request->icon
        ]);

        return $this->successResponse($feature , 200);

    }

    public function index(){
        $features = Feature::latest()->get();
        return $this->successResponse(FeatureResource::collection($features),200);
    }

    public  function show(Feature $feature){
        return $this->successResponse(new FeatureResource($feature),200);

    }

    public  function update(Request $request , Feature $feature){
        $validator = Validator::make($request->all(),[
            'title' => 'required|string' ,
            'body' => 'required|string' ,
            'icon' => 'required|string' ,
        ]);

        if($validator->fails()){
            return $this->errorResponse($validator->messages(),422);
        }


        $feature->update([
            'title' => $request->title ,
            'body' => $request->body ,
            'icon' => $request->icon
        ]);

        return $this->successResponse(new FeatureResource($feature),201);

    }

    public function destroy(Feature $feature){
        $feature->delete();
        return $this->successResponse('your feature has been deleted successfully',200);
    }
}
