<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\ResourcesHelper;

class ResourceHelperProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(ResourcesHelper::class, function (){
            return new ResourcesHelper();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
