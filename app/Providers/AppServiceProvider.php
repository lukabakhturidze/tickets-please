<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Illuminate\Auth\Notifications\ResetPassword;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Password::defaults(function (){
            $rule = Password::min(8)->mixedCase()->numbers();
            return $rule;
        });

        ResetPassword::createUrlUsing(function (User $user, string $token){
            return config('app.frontend_base_url')."/reset-password/".$token."?email=".$user->email;
        });


    }
}
