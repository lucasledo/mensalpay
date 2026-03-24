<?php

namespace App\Http\Requests\User;

use App\Http\Requests\BaseRequest;

class UserUpdateRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $id = $this->route('user');
        
        return [
            'name'      => ['required', 'string'],
            'email'     => ['required', 'email', "unique:users,email,{$id}"],
            'password'  => ['nullable', 'min:6'],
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
