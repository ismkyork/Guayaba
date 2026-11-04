<?php

namespace App\Http\Controllers;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    /**
     * Vista de edición del perfil del usuario
     */
    public function edit(Request $request): Response
    {
        $user = $request->user()->load('developerProfile');

        return Inertia::render('Profile/Edit', [
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'status' => session('status'),
            // Si el usuario aún no tiene portafolio creado, enviamos una estructura vacía segura para Vue
            'developerProfile' => $user->developerProfile ?? [
                'bio' => '',
                'main_role' => '',
                'portfolio_url' => '',
                'github_url' => '',
                'linkedin_url' => '',
                'portfolio_sections' => [],
            ],
        ]);
    }

    /**
     * Actualiza los datos del usuario
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
        {
            $user = $request->user();
            
            // 1. Validamos todos los datos que llegan
            $validatedData = $request->validated();
            $portfolioFields = [
            'bio',
            'main_role',
            'portfolio_url',
            'github_url',
            'linkedin_url',
            'portfolio_sections',
        ];
            $portfolioData = null;

            if ($request->hasAny($portfolioFields)) {
            $portfolioData = $request->validate([
                'bio' => ['nullable', 'string', 'max:1000'],
                'main_role' => ['nullable', 'string', 'max:100'],
                'portfolio_url' => ['nullable', 'url', 'max:255'],
                'github_url' => ['nullable', 'url', 'max:255'],
                'linkedin_url' => ['nullable', 'url', 'max:255'],

                // Validación de las secciones dinámicas del portafolio (estructura JSON)
                'portfolio_sections' => ['nullable', 'array', 'max:10'],
                'portfolio_sections.*.title' => ['required', 'string', 'max:80'],
                'portfolio_sections.*.links' => ['required', 'array', 'min:1', 'max:15'],
                'portfolio_sections.*.links.*.label' => ['required', 'string', 'max:80'],
                'portfolio_sections.*.links.*.url' => ['required', 'url', 'max:500'],
            ]);
        }
        DB::transaction(function () use ($user, $request, $validatedData, $portfolioData) {
            // 2. CRÍTICO: Quitamos el archivo de la matriz de datos para que 
            // Laravel no intente guardar el objeto binario directamente en la BDD
            unset($validatedData['profile_photo']);
            
            // 3. Llenamos el modelo solo con los datos de texto (nombre, apellido, email)
            $user->fill($validatedData);

            // 4. Procesamos la foto de manera independiente
            if ($request->hasFile('profile_photo')) {
                // Borramos la anterior si existe
                if ($user->profile_photo) {
                    Storage::disk('public')->delete($user->profile_photo);
                }

                // Guardamos el archivo físico y obtenemos su ruta (texto)
                $path = $request->file('profile_photo')->store('profile-photos', 'public');
                
                // Le asignamos el texto limpio a la columna
                $user->profile_photo = $path;
            }

            if ($user->isDirty('email')) {
                $user->email_verified_at = null;
            }

            $user->save();

            if ($portfolioData !== null) {
                $user->developerProfile()->updateOrCreate(
                    ['user_id' => $user->id],
                    $portfolioData
                );
            }
        });

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
        }

    /**
     * Elimina la cuenta del usuario
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Bloquear la eliminación si el usuario tiene proyectos, contratos o pagos activos
        if (method_exists($user, 'hasActiveCommitments') && $user->hasActiveCommitments()) {
            return back()->withErrors([
                'password' => 'No puedes eliminar tu cuenta mientras tengas proyectos, contratos o pagos en curso.',
            ]);
        }

        // Si tenía foto de perfil almacenada, la eliminamos del disco público para no dejar archivos huérfanos
        if ($user->profile_photo) {
            Storage::disk('public')->delete($user->profile_photo);
        }

        Auth::logout();

        $user->delete();

        // Invalidamos la sesión actual y regeneramos el token CSRF por seguridad
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
