<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserAdressResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
         return [
            'id' => $this->id,
            'title' => $this->title,
            'cellphone' => $this->cellphone,
            'postal_code' => $this->postal_code,
            'province_id' => $this->province_id,
            'province_name' => $this->whenLoaded('province')->name,
            'city_id' => $this->city_id,
            'city_name' => $this->whenLoaded('city')->name,
            'address' => $this->address,
        ];
    }
}
