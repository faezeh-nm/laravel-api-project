<?php

namespace App\Http\Resources;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name ,
            'id' => $this->id ,
            'status' => $this->status ,
            'products' => ProductResource::collection($this->whenLoaded('products' , function(){
                return $this->products->load('images');
            }))
        ];
    }
}
