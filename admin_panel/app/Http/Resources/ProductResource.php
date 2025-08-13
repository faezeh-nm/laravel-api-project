<?php

namespace App\Http\Resources;

use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id ,
            'name' => $this->name ,
            'slug' => $this->slug ,
            'category' => new CategoryResource($this->whenLoaded('category')) ,
            'primary_image' => url(env('PRODUCT_IMAGES_UPLOAD_PATH') . $this->primary_image) ,
            'images' => ProductImageResource::collection($this->whenLoaded('images')) ,
            'descriotion' => $this->descriotion ,
            'is_sale' => $this->is_sale ,
            'price' => $this->price ,
            'quantity' => $this->quantity ,
            'sale_price' => $this->sale_price ,
            'status' => $this->status ,
            'status_value' => $this->getRawOriginal('status'),
            'date_on_sale_from' => verta($this->date_on_sale_from)->formatDatetime() ,
            'date_on_sale_to' => verta($this->date_on_sale_to)->formatDatetime() ,
            'date_on_sale_from_gergorian' => $this->date_on_sale_from ,
            'date_on_sale_to_gergorian' => $this->date_on_sale_to
        ];
    }
}
