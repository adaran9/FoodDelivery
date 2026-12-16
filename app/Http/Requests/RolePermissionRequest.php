<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RolePermissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // the setup page picks a role and needs at least one permission; the edit page may clear them all
        return $this->routeIs('role.permission.store')
            ? ['role_id' => 'required|exists:roles,id', 'permission' => 'required|array', 'permission.*' => 'exists:permissions,id']
            : ['permission' => 'nullable|array', 'permission.*' => 'exists:permissions,id'];
    }
}
