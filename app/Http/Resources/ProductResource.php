<?php

namespace App\Http\Resources;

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
            "id" => $this->id,
            "user_id" => $this->user_id,
            "store_id" => $this->store_id,
            "brand_id" => $this->brand_id,
            "title" => $this->title,
            "thumbnail" => $this->thumbnail,
            "price" => $this->price,
            "size" => $this->size,
            "color" => $this->color,
            "description" => $this->description,
        ];
    }
}
