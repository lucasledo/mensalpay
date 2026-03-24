<?php

namespace App\Http\Requests\Setting;

use App\Http\Requests\BaseRequest;

class SettingStoreRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {        
        return [
            'key'       => ['required', 'string', 'unique:settings,key'],
            'type'      => ['required', 'string'],
            'value'     => ['required'],
        ];
    }

    public function attributes(): array
    {
        return [
            'key'       => 'Chave',
            'type'      => 'Tipo',
            'value'     => 'Valor',
        ];
    }
}
