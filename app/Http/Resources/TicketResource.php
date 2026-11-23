<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Helpers\Facades\ResourcesHelperFacade;


class TicketResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        return [
            "type" => "ticket",
            "id" => $this -> whenHas('id'),
            "attributes" => [
                "title" => $this -> whenHas('title'),
                "status" => $this -> whenHas('status'),
                "description" => $this -> whenHas('description'),
                "user_id" => $this -> whenHas('user_id')
            ],
            "relationships" => [
                "user" => $this -> when(ResourcesHelperFacade::includes('user'), function (){
                    return[
                        "data" => new UserResource($this->whenLoaded('user')),
                    ];
                })
            ],
            "links" => [
                "self" => route('api_v1.tickets.show', ["ticket" => $this->id]),
            ],
        ];
    }
}
