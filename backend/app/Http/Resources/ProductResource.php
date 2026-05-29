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
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description ?? 'No description provided',
            'price' => (float) $this->price,
            'formattted_price' => '₱' . number_format($this->price, 2),
            'stock_quantity' => $this->stock_quantity,
            'stock' => (int) $this->stock_quantity ,
            'is_low_stock' => $this->stock_quantity < 10,
            'image_url' => $this->image_url


        ];

        // return parent::toArray($request);


    }
}
