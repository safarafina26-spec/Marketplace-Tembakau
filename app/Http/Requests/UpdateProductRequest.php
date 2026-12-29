<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        $product = $this->route('product');

        return $product && ($this->user()->isAdmin() || $product->user_id === $this->user()->id);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:180'],
            'category_id' => ['required', 'exists:categories,id'],
            'tobacco_type' => ['required', 'string', 'max:100'],
            'variety' => ['nullable', 'string', 'max:100'],
            'grade' => ['required', 'string', 'max:50'],
            'weight' => ['required', 'numeric', 'min:0.1', 'max:100000'],
            'weight_unit' => ['required', 'in:kg,kuintal,ton'],
            'initial_price' => ['required', 'numeric', 'min:1000', 'max:100000000'],
            'stock' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'origin_kecamatan' => ['required', 'string', 'max:100'],
            'origin_location' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'min:10', 'max:5000'],
            'status' => ['required', 'in:draft,active,sold_out,archived'],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
