<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\projectMatch;

class Message extends Model
{
    protected $fillable = ['match_id', 'sender_id', 'content', 'is_read'];

    // Los mensajes pertenecen a un Match específico
    public function projectMatch()
    {
        return $this->belongsTo(ProjectMatch::class, 'project_match_id');
    }

    // Quién envió el mensaje
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}