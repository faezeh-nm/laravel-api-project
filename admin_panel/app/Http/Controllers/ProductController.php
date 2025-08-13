<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Models\ProductImage;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

use function PHPUnit\Framework\fileExists;

class ProductController extends ApiController
{
    public function store(Request $request)
    {



        $validator = Validator::make($request->all(), [
            'primary_image' => 'required|image|max:500',
            'name' => 'required|string',
            'category_id' => 'required|integer',
            'description' => 'required|string',
            'price' => 'required|integer',
            'status' => 'required|integer',
            'quantity' => 'required|integer',
            'sale_price' => 'nullable|integer',
            'date_on_sale_from' => 'nullable|date_format:Y/m/d H:i:s',
            'date_on_sale_to' => 'nullable|date_format:Y/m/d H:i:s',
            'images.*' => 'nullable|image|max:500'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->messages(), 422);
        }

        $primaryImageName = Carbon::now()->microsecond . '_' . $request->primary_image->getClientOriginalName();
        $request->primary_image->storeAs('images/products', $primaryImageName);

        if ($request->has('images') && $request->images !== null) {
            $fileNameImages = [];
            foreach($request->images as $image) {
                $imageName = Carbon::now()->microsecond . '_' . $image->getClientOriginalName();
                $image->storeAs('images/products', $imageName);
                array_push($fileNameImages, $imageName);
            }
        }
        // dd($primaryImageName, $fileNameImages);

        DB::beginTransaction();

        $product = Product::create([
            'name' => $request->name,
            'slug' => $this->makeSlug($request->name),
            'category_id' => $request->category_id,
            'primary_image' =>  $primaryImageName,
            'description' => $request->description,
            'status' => $request->status,
            'price' => $request->price,
            'quantity' => $request->quantity,
            'sale_price' => $request->sale_price !== null ? $request->sale_price : 0,
            'date_on_sale_from' => $request->date_on_sale_from,
            'date_on_sale_to' => $request->date_on_sale_to,
        ]);

        if ($request->has('images') && $request->images !== null) {
            foreach($fileNameImages as $fileNameImage) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $fileNameImage
                ]);
            }
        }

        DB::commit();
    }

    public function makeSlug($string)
    {
        $slug = slugify($string);
        $count = Product::whereRaw("slug RLIKE '^{$slug}(-[0-9]+)?$'")->count();
        return $count ? "{$slug}-{$count}" : $slug;
    }

    public function index(){

        $products = Product::latest()->paginate(perPage: 2);
        return $this->successResponse([
            'products' => ProductResource::collection($products->load('category')->load('images')),
            'links' => ProductResource::collection($products)->response()->getData()->links,
            'meta' => ProductResource::collection($products)->response()->getData()->meta
        ]);
    }


    public function show(Product $product){

        return $this->successResponse(new ProductResource($product->load('category')->load('images')));
    }

    public function update(Request $request, Product $product)
    {
        $validator = Validator::make($request->all(), [
            'primary_image' => 'nullable|image|max:500',
            'name' => 'required|string',
            'category_id' => 'required|integer',
            'description' => 'required|string',
            'price' => 'required|integer',
            'status' => 'required|integer',
            'quantity' => 'required|integer',
            'sale_price' => 'nullable|integer',
            'date_on_sale_from' => 'nullable|date_format:Y/m/d H:i:s',
            'date_on_sale_to' => 'nullable|date_format:Y/m/d H:i:s',
            'images.*' => 'nullable|image|max:500'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->messages(), 422);
        }

        if ($request->has('primary_image') && $request->primary_image !== null) {
            Storage::delete(env('PRODUCT_IMAGES_UPLOAD_PATH') . $product->primary_image);

            $primaryImageName = Carbon::now()->microsecond . '_' . $request->primary_image->getClientOriginalName();
            $request->primary_image->storeAs('images/products', $primaryImageName);
        }

        if ($request->has('images') && $request->images !== null) {
            $fileNameImages = [];
            foreach ($request->images as $image) {
                $imageName = Carbon::now()->microsecond . '_' . $image->getClientOriginalName();
                $image->storeAs('images/products', $imageName);
                array_push($fileNameImages, $imageName);
            }
        }
        // dd($primaryImageName, $fileNameImages);

        DB::beginTransaction();

        $product ->update([
            'name' => $request->name,
            'slug' => $request->name != $product->name ? $this->makeSlug($request->name) : $product->slug,
            'category_id' => $request->category_id,
            'primary_image' => $request->primary_image !== null ? $primaryImageName : $product->primary_image,
            'description' => $request->description,
            'status' => $request->status,
            'price' => $request->price,
            'quantity' => $request->quantity,
            'sale_price' => $request->sale_price,
            'date_on_sale_from' => $request->date_on_sale_from,
            'date_on_sale_to' => $request->date_on_sale_to,
        ]);

        if ($request->has('images') && $request->images !== null) {
            foreach ($product->images as $productImage) {
                Storage::delete(env('PRODUCT_IMAGES_UPLOAD_PATH') . $productImage->image);
                $productImage->delete();
            }

            foreach ($fileNameImages as $fileNameImage) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $fileNameImage
                ]);
            }
        }

        DB::commit();

        return $this->successResponse(new ProductResource($product->load('category')->load('images')));
    }


    public function destroy(Product $product)
    {
        DB::beginTransaction();

        foreach ($product->images as $productImage) {
            $productImage->delete();
        }
        $product->delete();

        DB::commit();

        return $this->successResponse(new ProductResource($product));
    }
}

