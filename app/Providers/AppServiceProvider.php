<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        Gate::define('update-evryThing', function($user){
            return $user->isSuperAdmin();
        });
        
        Gate::define('update-users', function($user){
            return $user->isAdmin();
        });

        Gate::define('update-products', function($user){
            return $user->isSeller();
        });

        Gate::define('Shipping', function($user){
            return $user->isShippingCompany();
        });

        Gate::define('Delivery', function($user){
            return $user->isDelivery();
        });
        
        Gate::define('become-seller', function ($user) {

            return !$user->isSeller();
        });
    }
}
