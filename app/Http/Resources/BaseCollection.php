<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class BaseCollection extends ResourceCollection
{
    public function __construct($resource, $modelResourceClassString){
        $this -> collects = $modelResourceClassString;
        parent::__construct($resource);
    }
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        return [
            "data" => $this -> collection,
            "meta" => [
                "total" => $this -> total(),
                "from" => $this -> firstItem(),
                "to" => $this -> lastItem(),
                "page" => $this -> currentPage(),
                "count" => $this -> count(),
            ]
        ];
    }
}
