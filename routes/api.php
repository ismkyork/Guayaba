<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AiGeneratorController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\DiditController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/ai/generate-project', [AiGeneratorController::class, 'generateProjectDetails']);
Route::post('/projects', [ProjectController::class, 'store']);
Route::post('/didit/webhook', [DiditController::class, 'webhook']);