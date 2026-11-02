<?php

namespace App\Models;

use App\Models\Project;
use App\Models\ProjectMatch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Squad extends Model
{
    use HasFactory;

    // Que columnas se pueden rellenar desde un form web -MB
    protected $fillable = [
        'leader_user_id',
        'plan_type',
        'squad_name',
        'max_capacity',
        'specialty',
        'reputation_score',
        'paypal_subscription_id',
        'logo_path',
        'description'
    ];

    // Error update_at, cuando cree la columna, lo quitamos -MB
    const UPDATED_AT = null;

    /**
     * Relación: Un Squad pertenece a un Líder (que es un Usuario)
     * Busca la columna 'leader_user_id' en la tabla squads y la conecta con 'id' de users.
     */
    public function leader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'leader_user_id');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'squad_user')
                ->withPivot('accepted') 
                ->withTimestamps();
    }

   

    public function projects()
    {
        return $this->hasManyThrough(
            Project::class,
            ProjectMatch::class,
            'squad_id', // Foreign key on project_matches table...
            'id', // Foreign key on projects table...
            'id', // Local key on squads table...
            'project_id' // Local key on project_matches table...
        )->whereIn('project_matches.status', [ProjectMatch::STATUS_CONTRACT_SIGNED, 'accepted']);
    }

    public function getAvailableCapacityAttribute()
    {
        // Sumamos la complejidad de los proyectos que tienen en estado de carga (in_progress, matched)
        $puntosOcupados = $this->projects()
                            // AQUÍ ESTÁ LA MAGIA: Le decimos explícitamente a MySQL que mire la tabla projects
                            ->where('projects.status', 'in_progress')
                            ->sum('complexity_score');
                            
        // La capacidad disponible es su máximo nivel menos lo que están trabajando hoy
        return $this->max_capacity - $puntosOcupados;
    }
    public function wallet()
    {
        return $this->morphOne(Wallet::class, 'walletable');
    }

    public function portfolioProjects()
    {
        return $this->hasMany(SquadProject::class);
    }
    // Un Squad domina múltiples tecnologías (Skills)
    public function skills()
    {
        return $this->belongsToMany(Skill::class);
    }
    public function matches(): HasMany
    {
        return $this->hasMany(ProjectMatch::class, 'squad_id');
    }

    //Verifica si el squad tiene negociaciones, contratos activos o proyectos en curso
    public function hasActiveCommitments(): bool
    {
        return $this->matches()
            ->whereIn('status', [
                ProjectMatch::STATUS_IN_NEGOTIATION,
                ProjectMatch::STATUS_CONTRACT_SIGNED,
                'accepted',
            ])
            ->whereHas('project', function ($query) {
                $query->whereIn('status', ['open', 'matched', 'in_progress']);
            })
            ->exists();
    }
}
