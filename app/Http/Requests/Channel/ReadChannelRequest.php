<?php

namespace App\Http\Requests\Channel;

use Illuminate\Foundation\Http\FormRequest;

class ReadChannelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => [
                'nullable',
                'string',
            ],
            'company_id' => [
                'nullable',
                'string',
            ],
            'team_id' => [
                'nullable',
                'string',
            ],
            'type' => [
                'nullable',
                'in:direct,public,private',
            ],
        ];
    }
}