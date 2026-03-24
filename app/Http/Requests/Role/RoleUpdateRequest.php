<?php

namespace App\Http\Requests\Role;

use App\Http\Requests\BaseRequest;

class RoleUpdateRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {        
        return [
            'name'          => ['required', 'string', "unique:roles,name,{$this->route('role')}"],
            'permissions'   => ['required', 'array'],
            'permissions.*' => ['exists:permissions,name'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name'          => 'Nome',
            'permissions'   => 'Permissões',
        ];
    }
}
