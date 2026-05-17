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
    
    public function users()
    {
        return $this->belongsToMany(User::class);
    }
}