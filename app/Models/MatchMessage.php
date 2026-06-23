<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchMessage extends Model
{
    protected $fillable = [
        'project_match_id',
        'sender_id',
        'sender_type',
        'text',
    ];

    public function projectMatch()
    {
        return $this->belongsTo(ProjectMatch::class, 'project_match_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}
