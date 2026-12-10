<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CouponRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'coupon_name' => 'required|string|max:255',
            'coupon_desc' => 'nullable|string',
            'discount' => 'required|numeric|min:0|max:100',
            'validity' => 'required|date|after_or_equal:today',
        ];
    }

    public function messages(): array
    {
        return [
            'coupon_name.required' => 'The coupon name is required.',
            'discount.required' => 'The discount is required.',
            'discount.min' => 'The discount must be at least 0%.',
            'discount.max' => 'The discount must not exceed 100%.',
            'validity.required' => 'The validity date is required.',
            'validity.after_or_equal' => 'The validity date must be today or later.',
        ];
    }
}
