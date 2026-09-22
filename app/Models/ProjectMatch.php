<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectMatch extends Model
{
    use HasFactory, \Illuminate\Database\Eloquent\SoftDeletes;
    // Se usan constantes de clase 
    public const STATUS_PENDING = 'pending';
    public const STATUS_IN_NEGOTIATION = 'in_negotiation';
    public const STATUS_CONTRACT_SIGNED = 'contract_signed';
    public const STATUS_AUTO_REJECTED = 'auto_rejected';
    public const STATUS_FAILED_NEGOTIATION = 'failed_negotiation';
    public const STATUS_INVITED_BY_CLIENT = 'invited_by_client';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_REJECTED_BY_SQUAD = 'rejected_by_squad';

    protected $fillable = [
        'project_id',
        'squad_id',
        'status',
        'is_liked',
        'client_accepted',
        'squad_accepted',
        'negotiation_started_at',
        'proposed_price',         
        'proposed_duration_days'
    ];

    //Convierte los 1 y 0 en booleanos
    protected $casts = [
        'client_accepted' => 'boolean',
        'squad_accepted' => 'boolean',
        'is_liked' => 'boolean',
        'negotiation_started_at' => 'datetime',
        'proposed_price' => 'decimal:2',      
        'proposed_duration_days' => 'integer'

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
        return $this->hasMany(MatchMessage::class, 'project_match_id');
    }
}