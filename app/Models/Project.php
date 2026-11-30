<?php

namespace App\Models;
use App\Models\Milestone;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends Model
{
    use HasFactory;
    public const STATUS_OPEN = 'open';
    public const STATUS_MATCHED = 'matched';

    public function priorityLabel(): string
    {
        $score = (int) ($this->complexity_score ?? 0);

        return match (true) {
            $score >= 76 => 'CRITICA',
            $score >= 51 => 'ALTA',
            $score >= 26 => 'MEDIA',
            default      => 'BAJA',
        };
    }

    // Protegemos las columnas contra asignación masiva -MB
    protected $fillable = [
        'client_id',
        'title',
        'general_objective',
        'detailed_requirements',
        'budget_range',
        'complexity_score',
        'status', // open, matched, in_progress, completed 
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function matches(){
        return $this->hasMany(ProjectMatch::class, 'project_id');
    }
    public function squad()
    {
        return $this->hasOneThrough(
            Squad::class,
            ProjectMatch::class,
            'project_id', // Foránea en project_matches
            'id',         // Local en squads
            'id',         // Local en projects
            'squad_id'    // Foránea en project_matches
        )->where('project_matches.status', ProjectMatch::STATUS_CONTRACT_SIGNED);
    }
        // Tecnologías que requiere este proyecto
    public function skills()
    {
        return $this->belongsToMany(Skill::class);
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(Milestone::class);
    }

    // Regla Freemium: Destacamos primero en el Marketplace los proyectos publicados por Clientes Pro
    public function scopePrioritizeProClients(Builder $query): Builder
    {
        return $query->orderByDesc(
            Client::select('plan_type')
                ->whereColumn('clients.id', 'projects.client_id')
                ->limit(1)
        );
    }

}