<?php

namespace App\Http\Requests\Member;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => [
                'required',
                'string',
            ],
            'company_id' => [
                'required_without:team_id',
                'prohibited_with:team_id',
                'nullable',
                'string',
            ],
            'team_id' => [
                'required_without:company_id',
                'prohibited_with:company_id',
                'nullable',
                'string',
            ],
            'name' => [
                'sometimes',
                'required',
                'string',
                'max:120',
            ],
            'email' => [
                'sometimes',
                'required',
                'email',
                'max:255',
            ],
        ];
    }
}