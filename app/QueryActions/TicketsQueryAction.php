<?php

namespace App\QueryActions;
use App\QueryActions\BaseQueryAction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class TicketsQueryAction extends BaseQueryAction{

    public function __construct(Request $request, ?array $relationAndFieldsMap=[], ?array $availableSortsMap=[]){
        $localeRelationAndFieldsMap = count($relationAndFieldsMap)?$relationAndFieldsMap:[
            "user" => "user:id,name,email"
        ];
        $localeAvailableSortsMap = count($availableSortsMap)?$availableSortsMap:[
            "status" => "status",
            "title" => "title",
            "createdAt" => "created_at",
        ];

        parent::__construct($request, $localeRelationAndFieldsMap, $localeAvailableSortsMap);
    }

    

    public function status(?string $value=''): Builder{
        $explodedValues = explode(',', $value);
        return $this -> builder -> whereIn('status', $explodedValues);
    }
}