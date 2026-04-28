<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
/*schema es una clase que nos permite interactuar con la base de datos
*/
use Illuminate\Support\Facades\Schema; 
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
        /* Esta funcion establece la longitud predeterminada 
        para las columnas de tipo string osea 
varchar en la base de datos a 191 caracteres.
        */
        Schema::defaultStringLength(191); 
    }
}