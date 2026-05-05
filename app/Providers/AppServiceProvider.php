<?php

namespace App\Providers;


use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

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
        Vite::prefetch(concurrency: 3);

        //Regla global de contraseñas
        Password::defaults(function(){
            return Password::min(8)
                ->mixedCase() //Mayúscula y minúscula
                ->numbers()  // Por lo menos 1 número
                ->symbols() //Por lo menos 1 simbolo
                ->uncompromised(); // Revisión de filtraciones
        });
    }
}
