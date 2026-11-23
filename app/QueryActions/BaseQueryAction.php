<?php
namespace App\QueryActions;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

abstract class BaseQueryAction {
    protected Builder $builder;
    protected $request;
    protected $relationAndFieldsMap;
    protected $availableSortsMap;


    public function __construct(Request $request, ?array $relationAndFieldsMap=[], ?array $availableSortsMap=[]){
        $this -> request = $request;
        $this -> relationAndFieldsMap = $relationAndFieldsMap;
        $this -> availableSortsMap = $availableSortsMap;
    }

    public function filter(array $filtersArray): void{
        foreach($filtersArray as $key => $value){
            if(method_exists($this, $key)){
                $this -> $key($value);
            }
        }
    }

    public function includes(array $relationshipsArray): Builder{
        foreach($relationshipsArray as $i => $value){
            if(!array_key_exists($value, $this -> relationAndFieldsMap)){
                continue;
            }
            $this -> builder -> with($this -> relationAndFieldsMap[$value]);
        }
        return $this -> builder;
    }

    public function sort(string $sortValueString): Builder{
        $sortValues = explode(',', $sortValueString);

        foreach($sortValues as $sortValue){
            $direction = 'asc';

            if(str_starts_with($sortValue, '-')){
                $direction = 'desc';
                $sortValue = substr($sortValue, 1);
            }

            if(!array_key_exists($sortValue, $this -> availableSortsMap)){
                continue;
            }


            return $this->builder->orderBy($this -> availableSortsMap[$sortValue], $direction);

        }




        return $this -> builder;

    }


    public function apply(Builder $builder): Builder{
        $this -> builder = $builder;

        foreach($this -> request -> query() as $key => $value){

            if(method_exists($this, $key)){
                $this -> $key($value);
            }
        }


        return $this -> builder;
    }
}