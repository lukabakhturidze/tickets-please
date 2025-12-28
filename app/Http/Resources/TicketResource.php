<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        return [
            "type" => "ticket",
            "id" => $this -> id,
            "attributes" => [
                "title" => $this -> title,
                "status" => $this -> status,
                "description" => $this -> when($request -> routeIs('api_v1.tickets.show'), $this -> description),
            ],
            "relationships" => [
                "user" => [
                    "data" => $this -> whenLoaded('user', new UserResource($this->user)),
                    "links" => [
                        [
                            "self" => "to do..."
                        ]
                    ]
                ]
            ],
            "links" => [
                "self" => route('api_v1.tickets.index', [], true),
            ],
        ];
    }
}
