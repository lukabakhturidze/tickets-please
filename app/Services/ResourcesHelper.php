<?php
namespace App\Services;
class ResourcesHelper {
    public function includes(string $relationship){
        $relationships = request()->query('includes');



        if(!isset($relationships)){
            return false;
        }

        // $relationships = explode(',', $param);
        return in_array($relationship, $relationships);

    }
}