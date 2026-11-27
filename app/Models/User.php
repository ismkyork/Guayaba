<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Builder;
use App\Models\KycProfile;


use Illuminate\Database\Eloquent\Relations\HasManyThrough;

// verificación de email obligatoria (MustVerifyEmail)
class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;


    protected $fillable = [
        'name',
        'last_name',
        'email',
        'password',
        'kyc_verified',
        'kyc_status', // Peticion de Molina para estado de KYC
        'role_id',
        'profile_photo' //Petición de Molina 
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            // kyc_verified es booleano porque en la BDD es 1 o 0 -MB
            'kyc_verified' => 'boolean',
        ];
    }

    // Relacion: Un usuario pueder ser lider de UN (1) Squad. -MB
    public function ledSquad(): HasOne
    {
        return $this->hasOne(Squad::class, 'leader_user_id');
    }

    /**
     * Relación: Un usuario puede tener un perfil de cliente.
     * Busca la columna 'user_id' en la tabla 'clients'.
     */
    public function clientProfile(): HasOne
    {
        return $this->hasOne(Client::class, 'user_id');
    }

    // Relación: Un usuario puede ser miembro de muchos squads.
    public function squads(): BelongsToMany
    {
        return $this->belongsToMany(Squad::class, 'squad_user')
                ->withPivot('accepted') 
                ->withTimestamps();
    }

    
    // Relación 1 a 1 con el perfil de desarrollador y su portafolio
     
    public function developerProfile()
    {
        return $this->hasOne(DeveloperProfile::class);
    }

    //Relación: Un usuario tiene un rol (Admin, Cliente, Programador).

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Comprueba si el usuario tiene un rol específico.
     */
    public function hasRole(string $roleName): bool
    {
        // Verifica que el usuario tenga un rol asignado y que el nombre coincida
        return $this->role?->name === $roleName;
    }
    
    // Obtiene todos los proyectos pertenecientes al cliente a través de su perfil
    public function projects(): HasManyThrough
    {
        return $this->hasManyThrough(Project::class, Client::class);
    }

    // Comprueba si el usuario tiene un perfil de cliente con suscripción Pro
    public function hasProPlan(): bool
    {
        $this->loadMissing('clientProfile');
        return $this->clientProfile?->plan_type === 'pro';
    }

    /**
     * Verifica si el usuario tiene proyectos, contratos o pagos en curso (como cliente o desarrollador).
     */
    public function hasActiveCommitments(): bool
    {
        // 1. ¿Tiene proyectos activos como cliente?
        $hasClientProjects = $this->projects()
            ->whereIn('projects.status', ['open', 'matched', 'in_progress'])
            ->exists();

        if ($hasClientProjects) {
            return true;
        }

        // 2. ¿Lidera un squad con compromisos activos?
        if ($this->ledSquad && $this->ledSquad->hasActiveCommitments()) {
            return true;
        }

        // 3. ¿Es miembro aceptado de algún squad con compromisos activos?
        return $this->squads()
            ->wherePivot('accepted', true)
            ->whereHas('matches', function ($query) {
                $query->whereIn('status', [
                    ProjectMatch::STATUS_IN_NEGOTIATION,
                    ProjectMatch::STATUS_CONTRACT_SIGNED,
                ])->whereHas('project', function ($projectQuery) {
                    $projectQuery->whereIn('status', ['open', 'matched', 'in_progress']);
                });
            })
            ->exists();
    }
    /**
     * Filtrar únicamente a los usuarios con rol de Administrador.
     */
    public function scopeAdmins(Builder $query): Builder
    {
        return $query->whereHas('role', fn (Builder $q) => $q->where('name', 'admin'));
    }

    public function kycProfile()
    {
        return $this->hasOne(KycProfile::class);
    }

 
}
