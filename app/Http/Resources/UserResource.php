<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        return [
            "type" => "user",
            "id" => $this -> whenHas('id'),
            "attributes" => [
                "name" => $this -> whenHas('name'),
                "email" => $this -> whenHas('email'),
                "email_verified_at" => $this -> whenHas('email_verified_at'),
                "is_manager" => $this -> whenHas('is_manager'),
                "created_at" => $this -> whenHas('created_at'),
                "updated_at" => $this -> whenHas('updated_at'),
            ],
            "relationships" => [
                "tickets" => TicketResource::collection($this->whenLoaded('tickets'))
            ],
            "links" => [
                "self" => route('api_v1.users.show', ["user" => $this->id]),
            ]
        ];
    }
}
