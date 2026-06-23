<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    use HasFactory;

    //  Rompemos el candado de seguridad para estas columnas
    protected $fillable = [
        'walletable_type',
        'walletable_id',
        'balance_available',
        'balance_held',
    ];

    // El modelo es polimórfico (pertenece a un User, Client o Squad)
    public function walletable()
    {
        return $this->morphTo();
    }
}
