<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => $this->routeIs('roles.update') ? 'required|exists:roles,id' : 'prohibited',
            'name' => 'required|string|max:255',
        ];
    }
}
