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
            "id" => $this -> id,
            
            $this -> mergeWhen($request->routeIs('api_v1.users.*'), [
                "attributes" => [
                    "name" => $this -> name,
                    "email" => $this -> email,
                    "email_verified_at" => $this -> email_verified_at,
                ]
            ])
            
        ];
    }
}
