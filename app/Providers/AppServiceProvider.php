<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Antes lo registraba infyomlabs/adminlte-templates; las vistas ya están copiadas en resources/views/vendor
        View::addNamespace('adminlte-templates', resource_path('views/vendor/adminlte-templates'));
    }
}
