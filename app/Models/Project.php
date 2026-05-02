<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Project extends Model
{
    use HasFactory;

    // Protegemos las columnas contra asignación masiva -MB
    protected $fillable = [
        'client_id',
        'title',
        'general_objective',
        'detailed_requirements',
        'budget_range',
        'status', // open, matched, in_progress, completed 
    ];

    /**
     * Relación: Un Proyecto pertenece a un Cliente
     * Conecta 'client_id' de projects con el 'id' de clients.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}