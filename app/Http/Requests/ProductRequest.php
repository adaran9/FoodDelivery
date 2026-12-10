<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'city_id' => 'required|exists:cities,id',
            'menu_id' => 'required|exists:menus,id',
            'code' => 'nullable|string|max:50',
            'qty' => 'required|integer|min:1',
            'size' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'most_populer' => 'nullable|boolean',
            'best_seller' => 'nullable|boolean',
            'status' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'client_id' => 'required|exists:clients,id', // Validăm clientul selectat

        ];
    }

    /**
     * @return string[]
     */
    public function messages(): array
    {
        return [
            'name.required' => 'The product name is required.',
            'category_id.required' => 'The category is required.',
            'city_id.required' => 'The city is required.',
            'menu_id.required' => 'The menu is required.',
            'qty.required' => 'The quantity is required.',
            'price.required' => 'The price is required.',
            'image.image' => 'The uploaded file must be an image.',
        ];
    }
}
