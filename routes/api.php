<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AiGeneratorController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\DiditController;
use App\Http\Controllers\EscrowController;
use App\Http\Controllers\ProjectSplitController;
use App\Http\Controllers\WebhookController;

use App\Models\User;
use App\Models\Project;
use App\Models\Milestone;
use Illuminate\Support\Facades\DB;

Route::get('/setup-escrow-test', function () {
    // 1. Creamos un usuario rápido
    $user = User::factory()->create([
        'email' => 'cliente_test_' . time() . '@guayaba.com',
        'password' => bcrypt('password123')
    ]);

    // 2. Creamos el proyecto
    $project = Project::create([
        'client_id' => $user->id,
        'title' => 'Plataforma de Prueba Escrow',
        'general_objective' => 'Probar los pagos con PayPal',
        'status' => 'open',
        'budget_range' => '1000-5000',
    ]);

    // 3. Creamos el Hito a cobrar
    $milestone = Milestone::create([
        'project_id' => $project->id,
        'title' => 'Anticipo Inicial (50%)',
        'amount' => 1500, // Le cobraremos $1,500 al cliente
        'status' => 'pending'
    ]);

    // 4. Generamos el token de autenticación
    $token = $user->createToken('test-token')->plainTextToken;

    return response()->json([
        'mensaje' => '¡Escenario listo para probar!',
        'paso_siguiente' => 'Copia este token y el milestone_id para probar PayPal',
        'milestone_id' => $milestone->id,
        'token' => $token
    ]);
});



Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::middleware('auth:sanctum')->group(function () {
    Route::post('/projects/{project}/splits', [ProjectSplitController::class, 'proposeSplits']);
    Route::post('/projects/{project}/splits/accept', [ProjectSplitController::class, 'acceptSplit']);
});

// En routes/api.php:
Route::post('/didit/webhook', [DiditController::class, 'webhook']);
Route::post('/webhooks/paypal', [WebhookController::class, 'handlePayPal']);

// Comentadas porque ya están protegidas con sesión web en routes/web.php:
// Route::post('/ai/generate-project', [AiGeneratorController::class, 'generateProjectDetails']);
// Route::post('/projects', [ProjectController::class, 'store']);
// Route::post('/milestones/{milestone}/fund', [EscrowController::class, 'fundMilestone']);
// Route::post('/milestones/{milestone}/pay/paypal', [EscrowController::class, 'payWithPayPal']);
// Route::get('/milestones/{milestone}/paypal/success', [EscrowController::class, 'capturePayPalPayment'])->name('paypal.success');
// Route::get('/milestones/{milestone}/paypal/cancel', [EscrowController::class, 'cancelPayPalPayment'])->name('paypal.cancel');