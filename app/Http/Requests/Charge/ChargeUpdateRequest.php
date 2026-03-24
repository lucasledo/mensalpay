<?php

namespace App\Http\Requests\Charge;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rules\Enum;
use App\Enum\ModelEnum;

class ChargeUpdateRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'      => ['sometimes', 'required', 'string'],
            'value'      => ['sometimes', 'required', 'numeric', 'min:0.01'],
            'type'       => ['sometimes', 'required', 'string'],
            'model'      => ['sometimes', 'required', new Enum(ModelEnum::class)],
            'content'    => ['nullable', 'string'],
            'partner_id' => ['sometimes', 'required', 'exists:partners,id'],
            'status'     => ['sometimes', 'required', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'partner_id'    => 'Sócio'
        ];
    }
}
