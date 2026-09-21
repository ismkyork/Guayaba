<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SquadProject extends Model
{
    use HasFactory;

    protected $fillable = [
        'squad_id',
        'title',
        'description',
        'image_path',
        'live_url',
    ];

    // Un proyecto de portafolio pertenece a un único Squad
    public function squad()
    {
        return $this->belongsTo(Squad::class);
    }
}