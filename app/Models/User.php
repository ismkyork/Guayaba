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

#[Fillable(['name', 'last_name', 'email', 'password', 'kyc_verified'])]

#[Hidden(['password'])]
class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    //Se elimina temporalmente el campo de la tabla
    public const UPDATED_AT = null;

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            // kyc_verified es booleano porque en la BDD es 1 o 0 -MB
            'kyc_verified' => 'boolean', 
        ];
    }

    // Relacion: Un usuario pueder ser lider de UN (1) Squad. -MB
    public function ledSquads(): HasOne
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
        return $this->belongsToMany(Squad::class, 'squad_user');
    }
}