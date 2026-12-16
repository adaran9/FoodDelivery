<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PermissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => $this->routeIs('permission.update') ? 'required|exists:permissions,id' : 'prohibited',
            'name' => 'required|string|max:255',
            'group_name' => 'required|string|max:255',
        ];
    }
}
