<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SquadMemberController;
use App\Http\Controllers\KycController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SquadController;
use Inertia\Inertia;
use App\Http\Controllers\AiGeneratorController;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
// Rutas públicas
Route::get('/squads/check/{token}', [SquadMemberController::class, 'check'])->name('squads.check');

// Grupo maestro para rutas protegidas (solo usuarios logueados y verificados)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Rutas KYC
    Route::get('/kyc/verify', function () {
        return Inertia::render('Auth/Kyc/Verify'); 
    })->name('kyc.verify');
    Route::post('/kyc/verify', [KycController::class, 'store'])->name('kyc.store');

    // Rutas de Equipos (Squads)
    Route::get('/squads', [SquadController::class, 'index'])->name('squads.index');
    Route::get('/squads/create', [SquadController::class, 'create'])->name('squads.create');
    Route::post('/squads', [SquadController::class, 'store'])->name('squads.store');
    
    // IMPORTANTE: Las rutas con parámetros dinámicos ({id}, {token}) deben ir al final
    Route::get('/squads/{id}', [SquadController::class, 'show'])->name('squads.show');
    
    // Rutas de Invitaciones y Miembros
    Route::post('/squads/join', [SquadMemberController::class, 'store'])->name('squads.join');
    Route::get('/squads/invitation/{token}', [SquadMemberController::class, 'accept'])->name('squads.invitation.accept');

});