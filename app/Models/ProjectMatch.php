<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectMatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'squad_id',
        'status', 
    ];


    public function project()
    {
        return $this->belongsTo(Project::class);
    }

   
    public function squad()
    {
        return $this->belongsTo(Squad::class);
    }

   
    public function messages()
    {
        return $this->hasMany(Message::class, 'match_id');
    }
}