<?php

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StoreUserRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            "data.attributes.name" => ['required', 'string'],
            "data.attributes.email" => ['required', 'email', 'unique:users,email'],
            "data.attributes.password" => ['required', Password::defaults()],
        ];
    }
}

