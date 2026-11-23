<?php
namespace App\QueryActions;
use App\QueryActions\BaseQueryAction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class UsersQueryAction extends BaseQueryAction {
    public function __construct(Request $request, ?array $relationAndFieldsMap=[], ?array $availableSortsMap=[]){
        $localeRelationAndFieldsMap = count($relationAndFieldsMap) > 0?$relationAndFieldsMap:[
            "tickets" => "tickets:id,title,user_id"
        ];
        $localeAvailableSortsMap = count($availableSortsMap) > 0?$availableSortsMap:[
            "name" => "name",
            "title" => "title",
            "createdAt" => "created_at",
        ];

        parent::__construct($request, $localeRelationAndFieldsMap, $localeAvailableSortsMap);
    }
    public function name(?string $nameQuery=''): Builder{
        return $this -> builder -> where('name', 'like', "%$nameQuery%");
    }
    public function createdAt(?string $dateQueryString=''): Builder{
        $dates = explode(',', $dateQueryString);

        if(count($dates) === 2){
            return $this -> builder -> whereBetween('created_at', $dates);
        }
        if(count($dates) === 1){
            return $this -> builder -> where('created_at', $dates);
        }
        return $this -> builder;

    }
}