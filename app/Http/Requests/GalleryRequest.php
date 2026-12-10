<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GalleryRequest extends FormRequest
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
            'gallery_img' => 'required',
            'gallery_img.*' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // Adăugat webp
        ];
    }

    /**
     * @return string[]
     */
    public function messages(): array
    {
        return [
            'gallery_img.*.required' => 'Please upload at least one image.',
            'gallery_img.*.image' => 'Each file must be an image.',
            'gallery_img.*.mimes' => 'Only jpg, jpeg, png, and gif files are allowed.',
            'gallery_img.*.max' => 'Each image must not exceed 2MB.',
        ];
    }
}
