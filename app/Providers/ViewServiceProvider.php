<?php

namespace App\Providers;

use App\View\Composers\CompanyComposer;
use Carbon\Laravel\ServiceProvider;
use Illuminate\Support\Facades\View;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //* Compartir una o mas variables a todas las vistas.
        View::share(['prueba'], 'Esta es una prueba locos.');

        //* Compatir una variable unicamente con una o mas vistas.
        // View::composer(['welcome'], function ($view) {
        //     $view->with('prueba2', 'Mensaje prueba 2');
        // });
        //* Creamos el composer en un archivo separado.
        View::composer(['welcome'], CompanyComposer::class);
    }
}
