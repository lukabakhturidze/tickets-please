<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Gate;

class BaseController extends Controller
{
    protected $policyClass;
    public function __construct()
    {
        Gate::guessPolicyNamesUsing(function (){
            return $this -> policyClass;
        });
    }
}
