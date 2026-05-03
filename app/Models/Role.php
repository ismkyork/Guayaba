<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasFactory;

    // Permitimos que se pueda guardar el nombre del rol
    protected $fillable = ['name'];

    // (Opcional pero recomendado) Relación: Un rol tiene muchos usuarios
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}