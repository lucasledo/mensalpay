<?php

namespace App\Http\Requests\User;

use App\Http\Requests\BaseRequest;

class UserStoreRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {        
        return [
            'name'      => ['required', 'string'],
            'email'     => ['required', 'email', "unique:users,email"],
            'password'  => ['required', 'min:6'],
            'roles'     => ['required', 'array'],
            'roles.*'   => ['exists:roles,name'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name'      => 'Nome',
            'email'     => 'Email',
            'password'  => 'Senha',
            'roles'     => 'Permissões',
        ];
    }
}
