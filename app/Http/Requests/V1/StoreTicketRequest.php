<?php

namespace App\Http\Requests\V1;

use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class StoreTicketRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            "data.attributes.title" => ['required', 'string'],
            "data.attributes.status" => ['required', Rule::in(Ticket::distinct()->pluck('status'))],
            "data.attributes.description" => ['required', 'string'],
            "data.attributes.user_id" => ['required', 'integer', 'exists:users,id'],
        ];
    }
}
