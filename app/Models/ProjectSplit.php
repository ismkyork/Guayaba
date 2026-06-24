<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectSplit extends Model
{
    protected $fillable = ['project_id', 'squad_id', 'user_id', 'percentage', 'status'];
}
