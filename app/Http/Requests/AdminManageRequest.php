<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdminManageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email' . ($id ? ',' . $id : ''),
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'password' => $id ? 'prohibited' : 'required|min:6|confirmed',
            'roles' => 'required|exists:roles,id',
        ];
    }
}
