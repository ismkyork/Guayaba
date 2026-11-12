<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Milestone extends Model
{
    use HasFactory;

    // 1. Permitimos que estos campos se llenen automáticamente
    protected $fillable = [
        'project_id', 
        'title', 
        'description', 
        'amount', 
        'status',
        'transaction_id', 
        'due_date'
    ];

    // 2. Le decimos que pertenece a un Proyecto
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}