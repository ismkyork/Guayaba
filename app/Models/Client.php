<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Client extends Model
{
    use HasFactory;

    // Los campos que se pueden llenar desde el Frontend
    protected $fillable = [
        'user_id',
        'plan_type',
        'client_type',
        'company_name',
        'industry',
        'description',
    ];

    /**
     * Relación Inversa: Un perfil de cliente le pertenece a un (1) Usuario.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
