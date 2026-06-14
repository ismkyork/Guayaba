<?php


use Illuminate\Support\Facades\Schedule;

//Archivo de rutas y planificador de tareas

// El servidor realiza la revisión cada minuto
Schedule::command('negotiations:abort-expired')->everyMinute();