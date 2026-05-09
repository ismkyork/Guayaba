<?php

namespace App\Providers;

//Importaciones necesarias
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     *  Inicializa los servicios globales.
     */
    public function boot(): void
    {
        // Permite que se vayan descargando los archivos del front en segundo plano
        Vite::prefetch(concurrency: 3);

        //Regla global de contraseñas para todo el proyecto
        Password::defaults(function(){
            return Password::min(8)
                ->mixedCase() //Mayúscula y minúscula
                ->numbers()  // Por lo menos 1 número
                ->symbols() //Por lo menos 1 simbolo
                ->uncompromised(); // Revisión de filtraciones
        });
    }
}
