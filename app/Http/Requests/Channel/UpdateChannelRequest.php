<?php

namespace App\Http\Requests\Channel;

use Illuminate\Foundation\Http\FormRequest;

class UpdateChannelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => [
                'required',
                'string',
            ],
            'name' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
            ],
            'description' => [
                'sometimes',
                'nullable',
                'string',
                'max:1000',
            ],
            'member_ids' => [
                'sometimes',
                'array',
                'min:1',
            ],
            'member_ids.*' => [
                'required',
                'string',
                'distinct',
            ],
        ];
    }
}