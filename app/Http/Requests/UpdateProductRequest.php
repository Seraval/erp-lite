<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sku' => 'sometimes|string|max:100|unique:products,sku,' . $this->route('product'),
            'part_number' => 'nullable|string|max:100',
            'brand' => 'nullable|string|max:100',
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'unit_price' => 'sometimes|numeric|min:0',
            'unit_of_measure' => 'sometimes|string|max:50',
            'category' => 'nullable|string|max:100',
            'is_active' => 'boolean',
        ];
    }
}
