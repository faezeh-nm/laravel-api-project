<?php

namespace App\Http\Controllers;

use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends ApiController
{
    public function index(){



            $categories = Category::latest()->paginate(1);
            return $this->successResponse([
                'categories' => CategoryResource::collection($categories),
                'links' => CategoryResource::collection($categories)->response()->getData()->links,
                'meta' => CategoryResource::collection($categories)->response()->getData()->meta,
                ]);

    }
}
