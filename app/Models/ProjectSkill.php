<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectSkill extends Model
{
    /**
     * Tabla pivote en singular definida en la migración.
     */
    protected $table = 'project_skill';

    /**
     * La migración de project_skill no incluye columnas created_at ni updated_at.
     */
    public $timestamps = false;

    protected $fillable = [
        'project_id',
        'skill_id',
    ];

    /**
     * Proyecto asociado a esta habilidad.
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Habilidad técnica asociada al proyecto.
     */
    public function skill(): BelongsTo
    {
        return $this->belongsTo(Skill::class);
    }
}
