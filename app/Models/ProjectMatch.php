<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectMatch extends Model
{
    use HasFactory;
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


    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

   
    public function squad(): BelongsTo
    {
        return $this->belongsTo(Squad::class);
    }

   
    public function messages(): HasMany
    {
        return $this->hasMany(MatchMessage::class, 'project_match_id');
    }

    //Verifica si el usuario es el cliente dueño del proyecto
    public function isClient(User $user): bool
    {
        $this->loadMissing('project.client');
        return $this->project?->client?->user_id === $user->id;
    }

    // Verifica si el usuario es el líder del escuadrón.
   
    public function isSquadLeader(User $user): bool
    {
        $this->loadMissing('squad.leader');
        return $this->squad?->leader?->id === $user->id;
    }

    
    // Verifica si el usuario está autorizado en esta negociación.
    
    public function isParticipant(User $user): bool
    {
        return $this->isClient($user) || $this->isSquadLeader($user);
    }

    
    // Obtiene el usuario receptor (la contraparte de quien envía el mensaje).
   
    public function getCounterpart(User $sender): ?User
    {
        $this->loadMissing(['project.client.user', 'squad.leader']);

        return $this->isClient($sender)
            ? $this->squad?->leader
            : $this->project?->client?->user;
    }
}