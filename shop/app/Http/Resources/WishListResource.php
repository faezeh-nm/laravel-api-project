<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WishListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $product = $this->whenLoaded('product');
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'product' => new ProductResource($product->load('category')->load('images'))
        ];
    }
}
