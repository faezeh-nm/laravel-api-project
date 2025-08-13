<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductImageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'image' => env('ADMIN_PANEL_URL') . env('PRODUCT_IMAGES_UPLOAD_PATH') . $this->image,
            'id' => $this->id ,
            'product_id' => $this->prioduct_id
        ];
    }
}
