<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SquadInvitation extends Model
{
    use HasFactory;

    // ----------------------------------------------
    // Los atributos que se pueden asignar masivamente.
    // ------------------------------------------------
    protected $fillable = [
        'squad_id',
        'email',
        'token',
        'status',
    ];

    /**
     * Relación: Una invitación pertenece a un Squad.
     */
    public function squad(): BelongsTo
    {
        return $this->belongsTo(Squad::class);
    }
}
