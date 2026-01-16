<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'sku' => $this->sku,
            'part_number' => $this->part_number,
            'brand' => $this->brand,
            'name' => $this->name,
            'description' => $this->description,
            'unit_price' => $this->unit_price,
            'unit_of_measure' => $this->unit_of_measure,
            'category' => $this->category,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'inventory' => InventoryResource::collection($this->whenLoaded('inventory')),
        ];
    }
}
