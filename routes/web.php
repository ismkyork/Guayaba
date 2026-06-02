<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SquadMemberController;
use App\Http\Controllers\ClientController;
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

// --- RUTA DE REDIRECCIÓN ---
// Esta es la ÚNICA que se llama /dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// --- RUTAS DEL ADMINISTRADOR ---
Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
});

// --- RUTAS DEL PROGRAMADOR (Squad Member) ---
Route::middleware(['auth', 'verified', 'role:squad_member'])->group(function () {
    Route::get('/developer/dashboard', [DashboardController::class, 'devDashboard'])->name('dev.dashboard');
    // Rutas de Invitaciones y Miembros
    Route::post('/squads/join', [\App\Http\Controllers\SquadMemberController::class, 'store'])->name('squads.join');
    Route::get('/squad/invitation/{token}', [\App\Http\Controllers\SquadMemberController::class, 'accept'])->name('squads.invitation.accept');
    //  crear equipo
    // Rutas de Equipos 
    Route::get('/squads', [\App\Http\Controllers\SquadController::class, 'index'])->name('squads.index');
    Route::get('/squads/create', [\App\Http\Controllers\SquadController::class, 'create'])->name('squads.create.view');
    Route::get('/squads/{id}', [\App\Http\Controllers\SquadController::class, 'show'])->name('squads.show');
    Route::post('/squads/create', [\App\Http\Controllers\SquadController::class, 'store'])->name('squads.store');
});

// --- RUTAS DEL CLIENTE ---
Route::middleware(['auth', 'verified', 'role:client'])->group(function () {
    
    // Su dashboard principal
    Route::get('/client/dashboard', [DashboardController::class, 'clientDashboard'])->name('client.dashboard');
    
    // Gestion de su Perfil de Cliente
    Route::get('/client/profile', [ClientController::class, 'edit'])->name('client.profile.edit');
    Route::post('/client/profile', [ClientController::class, 'store'])->name('client.profile.store');
    
});


// GRUPO DE RUTAS GENERALES 
require __DIR__.'/auth.php';
// Rutas públicas
Route::get('/squads/check/{token}', [SquadMemberController::class, 'check'])->name('squads.check');

Route::middleware(['auth', 'verified'])->group(function () {
    
    // Rutas KYC
    Route::get('/kyc/verify', function () {
        return Inertia::render('Auth/Kyc/Verify');
    })->name('kyc.verify');
    Route::post('/kyc/verify', [\App\Http\Controllers\KycController::class, 'store'])->name('kyc.store');
});