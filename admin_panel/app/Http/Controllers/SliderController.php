<?php

namespace App\Http\Controllers;

use App\Http\Resources\SliderResource;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;




class SliderController extends ApiController
{
    public  function store(Request $request){
        $validator = Validator::make($request->all(),[
            'title' => 'required|string' ,
            'body' => 'required|string' ,
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'link_title' => 'required|string' ,
            'link_address' => 'required|string'
        ]);

        if($validator->fails()){
            return $this->errorResponse($validator->messages(),422);
        }

        if($request->hasFile('image')){
            $imageName = Carbon::now()->microsecond . '_' . $request->image->getClientOriginalName();
            $request->image->storeAs('images/sliders' , $imageName);

        }

        $slider = Slider::create([
            'title' => $request->title ,
            'body' => $request->body ,
            'image' => $imageName ,
            'link_title' => $request->link_title ,
            'link_address' => $request->link_address
        ]);

        return $this->successResponse(new SliderResource($slider),201);

    }

    public  function index(){
        $Sliders = Slider::latest()->get();
        return $this->successResponse(SliderResource::collection($Sliders),200);

    }

    public  function show(Slider $slider){
        return $this->successResponse(new SliderResource($slider),200);

    }

    public  function update(Request $request , Slider $slider){
        $validator = Validator::make($request->all(),[
            'title' => 'required|string' ,
            'body' => 'required|string' ,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'link_title' => 'required|string' ,
            'link_address' => 'required|string'
        ]);

        if($validator->fails()){
            return $this->errorResponse($validator->messages(),422);
        }

        if($request->hasFile('image')){

            Storage::delete(env('SLIDER_IMAGES_UPLOAD_PATH').$slider->image);
            $imageName = Carbon::now()->microsecond . '_' . $request->image->getClientOriginalName();
            $request->image->storeAs('images/sliders' , $imageName);


        }

        $slider->update([
            'title' => $request->title ,
            'body' => $request->body ,
            'image' => $request->image !== null ? $imageName : $slider->image ,
            'link_title' => $request->link_title ,
            'link_address' => $request->link_address
        ]);

        return $this->successResponse(new SliderResource($slider),201);

    }

    public function destroy(Slider $slider){
        Storage::delete(env('SLIDER_IMAGES_UPLOAD_PATH').$slider->image);
        $slider->delete();
        return $this->successResponse('your slider has been deleted successfully',200);
    }

}
