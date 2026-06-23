<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Sanctum\HasApiTokens; //IMPORTAR SANCTUM AQUÍ
use App\Models\Client;



// verificación de email obligatoria (MustVerifyEmail)
class User extends Authenticatable implements MustVerifyEmail
{
    // 2. AÑADIR HasApiTokens AL INICIO DE ESTA LÍNEA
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

    // Relación: Un usuario puede ser miembro de un Squad.
    public function squads(): BelongsToMany
    {
        return $this->belongsToMany(Squad::class, 'squad_user')
                ->withPivot('accepted') 
                ->withTimestamps();
    }
    
    //Relación: Un usuario tiene un perfil KYC.

    public function kycProfile(): HasOne
    {
        return $this->hasOne(KycProfile::class);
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
        return $this->role !== null && $this->role->name === $roleName;
    }
    //Determina si el kyc está completo
    public function isKycComplete(): bool
    {
        return $this->kyc_verified === true && $this->kycProfile()->exists();
    }
}
