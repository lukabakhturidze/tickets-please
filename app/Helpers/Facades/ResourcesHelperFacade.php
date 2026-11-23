<?php
namespace App\Helpers\Facades;


use Illuminate\Support\Facades\Facade;
use App\Services\ResourcesHelper;

class ResourcesHelperFacade extends Facade {
    protected static function getFacadeAccessor(){
        return ResourcesHelper::class;
    }
}