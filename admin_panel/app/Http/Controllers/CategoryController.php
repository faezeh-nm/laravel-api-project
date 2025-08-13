<?php

namespace App\Http\Controllers;

use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends ApiController
{
    public function store(Request $request){


        $validator = Validator::make($request->all() , [

            'name' => 'required|string',
            'status' => 'required'
        ]);

        if($validator->fails()){
            return $this->errorResponse($validator->messages() , 422);
        }

        $category = Category::create([
            'name' => $request->name ,
            'status' => $request->status
        ]);

        return $this->successResponse(new CategoryResource($category));

    }

    public function update(Request $request , Category $category){


        $validator = Validator::make($request->all() , [

            'name' => 'required|string',
            'status' => 'required'
        ]);

        if($validator->fails()){
            return $this->errorResponse($validator->messages() , 422);
        }

        $category->update([
            'name' => $request->name ,
            'status' => $request->status
        ]);

        return $this->successResponse(new CategoryResource($category));

    }

    public function index(){

        $categories = Category::all();
        return $this->successResponse(CategoryResource::collection($categories->load('products')));
    }

    public function show(Category $category){
        return $this->successResponse(new CategoryResource($category));
    }

    public function destroy(Category $category){
        $category->delete();
        return $this->successResponse('your category is deleted successfully');
    }
}
