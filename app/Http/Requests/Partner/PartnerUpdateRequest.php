<?php

namespace App\Http\Requests\Partner;

use App\Http\Requests\BaseRequest;

class PartnerUpdateRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $id = $this->route('partner');

         return [
            'name'          => ['required', 'string'],
            'degree'        => ['required', 'string'],
            'phone'         => ['nullable', 'string'],
            'email'         => ['nullable', 'email'],
            'document'      => ['nullable', 'string', "unique:partners,document,{$id}"],
            'date_of_birth' => ['nullable', 'date'],
            'address'       => ['nullable', 'string'],
            'partner_id'    => ['nullable', 'exists:partners,id'],
            'status'        => ['required', 'string'],
        ];
    }
}
