<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'project_id', 
        'reviewer_id', 
        'reviewed_id', 
        'rating', 
        'comment'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }
}