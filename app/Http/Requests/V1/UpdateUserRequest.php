<?php

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdateUserRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            "data.attributes.name" => ['nullable', 'string'],
            "data.attributes.password" => ['nullable', Password::defaults()],
        ];
    }
}
