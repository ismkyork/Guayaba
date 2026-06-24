<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    protected $fillable = ['name', 'slug'];

    // Relación: Una habilidad pertenece a muchos proyectos
    public function projects()
    {
        return $this->belongsToMany(Project::class);
    }

    // Squads que dominan esta tecnología
    public function squads()
    {
        return $this->belongsToMany(Squad::class);
    }

    
    public function users()
    {
        return $this->belongsToMany(User::class);
    }
}