<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeveloperProfile extends Model
{
    use HasFactory;

    /**
     * Los atributos que son asignables masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'bio',
        'main_role',
        'portfolio_url',
        'github_url',
        'linkedin_url',
    ];

    /**
     * Obtiene el usuario dueño de este perfil profesional.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}