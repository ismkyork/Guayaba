<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Milestone extends Model
{
    use HasFactory;

    // Permitimos que estos campos se llenen automáticamente
    protected $fillable = [
        'project_id', 
        'title', 
        'description', 
        'amount', 
        'status',
        'transaction_id', 
        'due_date'
    ];

    public const STATUS_PENDING = 'pending';
    public const STATUS_FUNDED = 'funded';
    public const STATUS_IN_REVIEW = 'in_review';
    public const STATUS_COMPLETED = 'completed';

    // Le decimos que pertenece a un Proyecto
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
    /**
     * Indica si el hito aún se encuentra pendiente de financiamiento.
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }
}