<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SquadMemberController;
use App\Http\Controllers\KycController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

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


Route::get('/kyc/verify', function () {
    // La ruta apunta exactamente a la carpeta donde guardaste tu Verify.vue
    return Inertia::render('Auth/Kyc/Verify'); 
})->middleware(['auth', 'verified'])->name('kyc.verify');
Route::post('/kyc/verify', [KycController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('kyc.store');

// Ruta de unir usuarios a equipos
Route::post('/squads/join', [SquadMemberController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('squads.join');

