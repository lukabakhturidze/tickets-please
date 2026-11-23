<?php

namespace App\Http\Requests\V1;

use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class updateTicketRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            "data.attributes.title" => ['nullable', 'string'],
            "data.attributes.status" => ['nullable', Rule::in(Ticket::distinct()->pluck('status'))],
            "data.attributes.description" => ['nullable', 'string'],
            "data.attributes.user_id" => ['nullable', 'integer'],
        ];
    }
}
