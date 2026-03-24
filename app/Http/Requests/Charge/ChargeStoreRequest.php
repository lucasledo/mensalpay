<?php

namespace App\Http\Requests\Charge;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rules\Enum;
use App\Enum\ModelEnum;

class ChargeStoreRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'      => ['required', 'string'],
            'value'      => ['required', 'numeric', 'min:0.01'],
            'type'       => ['required', 'string'],
            'model'      => ['required', new Enum(ModelEnum::class)],
            'content'    => ['nullable', 'string'],
            'partner_id' => ['required', 'exists:partners,id'],
            'status'     => ['required', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'partner_id'    => 'Sócio'
        ];
    }
}
