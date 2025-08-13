<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends ApiController
{
    public function index(){

        $products = Product::where('status' , 1)->where('quantity' , '>' , 1 )->latest()->paginate(perPage: 2);
        return $this->successResponse([
            'products' => ProductResource::collection($products->load('category')->load('images')),
            'links' => ProductResource::collection($products)->response()->getData()->links,
            'meta' => ProductResource::collection($products)->response()->getData()->meta
        ]);
    }

    public function show(Product $product){


        return $this->successResponse(new ProductResource($product->load('category')->load('images')));
    }

    public function randomProduct(Request $request){
        $validator = Validator::make($request->all(),[
            'count' => 'required|integer'
        ]);

        if($validator->fails()){
            return $this->errorResponse($validator->messages(), 422);
        }

        $products = Product::where('status' , 1)->where('quantity' , '>' , 1 )->get()->random($request->count);
        return $this->successResponse(ProductResource::collection($products->load('category')->load('images')));


    }

    public function productTabs(Request $request){
        $validator = Validator::make($request->all() ,[
            'categories' => 'required'
        ]);

        if($validator->fails()){
            return $this->errorResponse($validator->messages(),422);
        }

        $categoryId = explode(',' , $request->categories);
        $categories = Category::find($categoryId);

        $tabPanel = [];
        foreach($categories as $category){
            array_push($tabPanel,ProductResource::collection($category->products()->where('status' , 1)->where('quantity' , '>' , 0)->take(3)->get()->load('images')));
        }

        return $this->successResponse([
            'tabList'=>$categories->pluck('name'),
            'tabPanel'=>$tabPanel
        ]);

    }

    public function menu(){
              $products = Product::where('status' , 1)->where('quantity' , '>' , 1 )->filter()->search()->paginate(perPage: 2);
        return $this->successResponse([
            'products' => ProductResource::collection($products->load('category')->load('images')),
            'links' => ProductResource::collection($products)->response()->getData()->links,
            'meta' => ProductResource::collection($products)->response()->getData()->meta
        ]);
    }
}
