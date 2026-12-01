<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SquadMemberController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DiditController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SquadController;
use Inertia\Inertia;
use App\Http\Controllers\AiGeneratorController;
use App\Http\Controllers\EscrowController;
use App\Http\Controllers\ProjectMatchController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\MilestoneController;
use App\Http\Controllers\MatchChatController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\SupportTicketController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ClientDashboardController;
use App\Http\Controllers\DeveloperDashboardController;
use App\Http\Controllers\ProjectSplitController;

Route::get('/', function () {
    return Inertia::render('Landing/Landing', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
})->name('landing');



// RUTAS PÚBLICAS (Invitaciones por correo)
// Esta ruta DEBE estar afuera del middleware auth para que un usuario sin cuenta pueda entrar
Route::get('/squad/invitation/check/{token}', [SquadMemberController::class, 'check'])->name('squads.invitation.check');


// --- RUTA DE REDIRECCIÓN ---
// Esta es la ÚNICA que se llama /dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// --- RUTAS DEL ADMINISTRADOR ---
Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    
    Route::get('/admin/chat', [AdminDashboardController::class, 'chat'])->name('admin.chat');
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/projects', [AdminDashboardController::class, 'projects'])->name('admin.projects');
    Route::get('/admin/support', [AdminDashboardController::class, 'support'])->name('admin.support');

    // CRUD de Usuarios
    Route::get('/admin/users', [AdminDashboardController::class, 'users'])->name('admin.users');
    Route::post('/admin/users', [AdminDashboardController::class, 'storeUser'])->name('admin.users.store');
    Route::patch('/admin/users/{user}', [AdminDashboardController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/admin/users/{user}', [AdminDashboardController::class, 'destroyUser'])->name('admin.users.destroy');

    // CRUD de Squads
    Route::get('/admin/squads', [AdminDashboardController::class, 'squads'])->name('admin.squads');
    Route::post('/admin/squads', [AdminDashboardController::class, 'storeSquad'])->name('admin.squads.store');
    Route::patch('/admin/squads/{squad}', [AdminDashboardController::class, 'updateSquad'])->name('admin.squads.update');
    Route::delete('/admin/squads/{squad}', [AdminDashboardController::class, 'destroySquad'])->name('admin.squads.destroy');

    // Support Tickets API for Admin
    Route::get('/api/support-tickets', [SupportTicketController::class, 'index'])->name('admin.tickets.index');
    Route::post('/support-tickets/{ticket}/close', [SupportTicketController::class, 'closeTicket']);
});

// --- RUTAS DEL PROGRAMADOR (Squad Member) ---
Route::middleware(['auth', 'verified', 'role:squad_member', 'check_invitation'])->group(function () {
    Route::get('/developer/dashboard', [DeveloperDashboardController::class, 'index'])->name('dev.dashboard');
    Route::get('/developer/projects', [DeveloperDashboardController::class, 'projects'])->name('dev.projects');
    Route::get('/developer/marketplace', [ProjectController::class, 'index'])->name('dev.marketplace');
    Route::get('/developer/support', [DeveloperDashboardController::class, 'support'])->name('dev.support');
    Route::get('/developer/chat', fn () => redirect()->route('messages.index'))->name('dev.chat');
    
    // Rutas de Invitaciones y Miembros
    Route::post('/squads/join', [SquadMemberController::class, 'store'])->name('squads.join');
    Route::get('/squad/invitation/{token}', [SquadMemberController::class, 'accept'])->name('squads.invitation.accept');
    Route::post('/squads/{squad}/reject-invitation', [SquadMemberController::class, 'reject'])->name('squads.invitation.reject');
    
    // Rutas de Equipos
    Route::get('/squads', [SquadController::class, 'index'])->name('squads.index');
    // El nombre coincide exactamente con el href de tu Dashboard.vue
    Route::get('/squads/create', [SquadController::class, 'create'])->name('squads.create');
    Route::post('/squads/create', [SquadController::class, 'store'])->name('squads.store');

    // --- GESTIÓN DEL ESCUADRON  ---
    // 1. Leer: Vista de configuración del equipo y lista de miembros
    Route::get('/squads/{squad}/edit', [SquadController::class, 'edit'])->name('squads.edit');
    // Actualizar datos generales del escuadrón (nombre, especialidad, descripción, logo)
    Route::match(['put', 'patch'], '/squads/{squad}', [SquadController::class, 'update'])->name('squads.update');
    // 2. Actualizar: Cambiar el rol de un miembro 
    Route::patch('/squads/{squad}/members/{user}', [SquadMemberController::class, 'update'])->name('squads.members.update');
    // 3. Eliminar: Expulsar a un miembro del equipo
    Route::delete('/squads/{squad}/members/{user}', [SquadMemberController::class, 'destroy'])->name('squads.members.destroy');
    // Carga del logo ruta
    Route::post('/squads/{squad}/logo', [SquadController::class, 'updateLogo'])->name('squads.logo.update');
    // Portafolio del escuadrón (agregar y eliminar proyectos)
    Route::post('/squads/{squad}/portfolio', [SquadController::class, 'storePortfolioProject'])->name('squads.portfolio.store');
    Route::delete('/squads/{squad}/portfolio/{squadProject}', [SquadController::class, 'destroyPortfolioProject'])->name('squads.portfolio.destroy');

    //Solicitar match
    Route::post('/projects/{project}/apply', [ProjectMatchController::class, 'apply'])->name('projects.apply');
    Route::post('/matches/{match}/accept-invitation', [ProjectMatchController::class, 'acceptInvitation'])->name('matches.acceptInvitation');
    Route::post('/matches/{match}/reject-invitation', [ProjectMatchController::class, 'rejectInvitation'])->name('matches.rejectInvitation');
});

// --- RUTAS DEL CLIENTE ---
Route::middleware(['auth', 'verified', 'role:client'])->group(function () {
    // Su dashboard principal
    Route::get('/client/dashboard', [ClientDashboardController::class, 'index'])->name('client.dashboard');
    Route::get('/client/projects', [ClientDashboardController::class, 'projects'])->name('client.projects');
    Route::get('/client/projects/create', [ClientDashboardController::class, 'createProject'])->name('client.projects.create');
    Route::get('/client/projects/{project}', [ProjectController::class, 'clientProjectDetail'])
        ->whereNumber('project')
        ->name('client.projects.show');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::post('/api/ai/generate-project', [AiGeneratorController::class, 'generateProjectDetails'])->name('ai.generate-project');
    Route::get('/client/support', [ClientDashboardController::class, 'support'])->name('client.support');
    Route::get('/client/chat', fn () => redirect()->route('messages.index'))->name('client.chat');
    Route::get('/client/marketplace', [ClientDashboardController::class, 'marketplace'])->name('client.marketplace');

    // Vista de Checkout de Pago de Hitos
    Route::get('/milestones/{milestone}/checkout', [EscrowController::class, 'checkout'])
        ->can('pay', 'milestone')
        ->name('milestones.checkout');

    // El cliente dispara el pago (Genera la orden y obtiene el link)
    Route::post('/milestones/{milestone}/pay', [EscrowController::class, 'payWithPayPal'])
        ->can('pay', 'milestone')
        ->name('paypal.pay');
    // PayPal devuelve al cliente aquí si el pago fue un éxito (Captura el dinero)
    Route::get('/milestones/{milestone}/paypal-success', [EscrowController::class, 'capturePayPalPayment'])
        ->can('pay', 'milestone')
        ->name('paypal.success');
    // PayPal devuelve al cliente aquí si canceló la ventana
    Route::get('/milestones/{milestone}/paypal-cancel', [EscrowController::class, 'cancelPayPalPayment'])
        ->can('pay', 'milestone')
        ->name('paypal.cancel');
    
    // Gestión de su Perfil de Cliente
    Route::get('/client/profile', fn () => redirect()->route('profile.edit', ['tab' => 'info']))
        ->name('client.profile.edit');
    Route::post('/client/profile', [ClientController::class, 'store'])->name('client.profile.store');

    //Gestión de Matches
    Route::post('/matches/{match}/accept', [ProjectMatchController::class, 'accept'])->name('matches.accept');
    Route::post('/matches/{match}/reject', [ProjectMatchController::class, 'reject'])->name('matches.reject');
    Route::post('/projects/{project}/invite', [ProjectMatchController::class, 'inviteSquad'])->name('matches.invite');

    
});


// GRUPO DE RUTAS GENERALES 
Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('/chatbot/message', [ChatbotController::class, 'sendMessage'])->name('chatbot.message');
    Route::get('/membership', fn () => redirect()->route('client.pricing'))->name('membership.index');

    Route::get('/messages', function (\Illuminate\Http\Request $request) {
        $user = $request->user();

        $match = \App\Models\ProjectMatch::whereHas('project.client', fn ($q) => $q->where('user_id', $user->id))
            ->orWhereHas('squad', fn ($q) => $q->where('leader_user_id', $user->id)
                ->orWhereHas('members', fn ($m) => $m->where('users.id', $user->id)))
            ->latest('id')
            ->first();

        if ($match) {
            return redirect()->route('chat.view', $match->id);
        }

        if ($user->clientProfile) {
            return redirect()->route('client.projects')
                ->with('error', 'Aún no tienes una sala de negociación activa.');
        }

        if ($user->developerProfile || $user->ledSquad) {
            return redirect()->route('dev.projects')
                ->with('error', 'Aún no tienes una sala de negociación activa.');
        }

        return redirect()->route('dashboard');
    })->name('messages.index');
    Route::post('/membership/upgrade', [MembershipController::class, 'upgrade'])->name('membership.upgrade');
    Route::post('/membership/downgrade', [MembershipController::class, 'downgrade'])->name('membership.downgrade');
    Route::get('/membership/pro-gate', [MembershipController::class, 'checkProUpgradeConditions'])
        ->name('membership.pro-gate');
    // Vista de Membresías / Upsell (Plan Pro)
    Route::get('/client/pricing', [MembershipController::class, 'pricing'])->name('client.pricing');
    Route::post('/subscription/create', [MembershipController::class, 'createPayPalSubscription'])->name('subscription.create');
    Route::get('/subscription/paypal-success', [MembershipController::class, 'capturePayPalSubscription'])->name('subscription.paypal.success');
    Route::get('/subscription/paypal-cancel', [MembershipController::class, 'cancelPayPalSubscription'])->name('subscription.paypal.cancel');

    // Support Tickets
    Route::post('/support-tickets', [SupportTicketController::class, 'store'])->name('support.tickets.store');
    Route::post('/support-tickets/{ticket}/messages', [SupportTicketController::class, 'storeMessage'])->name('support.tickets.messages.store');
    Route::get('/support-tickets/{ticket}', [SupportTicketController::class, 'show'])->name('support.tickets.show');
});

Route::middleware(['auth', 'verified'])->group(function () {

    
    // El desarrollador puede ver los detalles del proyecto
    Route::get('/squads/{squad}', [SquadController::class, 'show'])->name('squads.show');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
    
    // Rutas KYC
    Route::get('/kyc/verify', function () {
        return Inertia::render('Auth/Kyc/Verify');
    })->name('kyc.verify');

    Route::post('/didit/session', [DiditController::class, 'createSession'])->name('didit.session');

    //Rutas de notificaciones
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

    // Rutas del chat de negociación
    Route::get('/matches/{match}/chat', [ProjectMatchController::class, 'viewChat'])->name('chat.view');
    Route::post('/matches/{match}/propose-terms', [ProjectMatchController::class, 'proposeTerms'])->name('matches.proposeTerms');
    Route::post('/matches/{match}/approve', [ProjectMatchController::class, 'approveStep'])->name('matches.approve');
    Route::get('/api/matches/{match}/messages', [MatchChatController::class, 'show'])->name('api.matches.messages.show');
    Route::post('/api/matches/{match}/messages', [MatchChatController::class, 'store'])->name('api.matches.messages.store');
    Route::get('/matches/{match}/contract/download', [ProjectMatchController::class, 'downloadContract'])->name('matches.contract.download');

    // Rutas de Objetivos Dinámicos 
    Route::post('/projects/{project}/milestones', [MilestoneController::class, 'store'])->name('projects.milestones.store');
    Route::post('/milestones/{milestone}/submit', [MilestoneController::class, 'submit'])->name('milestones.submit');
    Route::post('/milestones/{milestone}/approve', [MilestoneController::class, 'approve'])->name('milestones.approve');

    // Rutas de Splits (Reparto de porcentajes del Squad)
    Route::post('/projects/{project}/splits', [ProjectSplitController::class, 'proposeSplits'])->name('projects.splits.store');
    Route::post('/projects/{project}/splits/accept', [ProjectSplitController::class, 'acceptSplit'])->name('projects.splits.accept');
    
});
 

// --- RUTAS DEL PERFIL DE USUARIO ---
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// EL ARCHIVO DE AUTENTICACIÓN
require __DIR__.'/auth.php';