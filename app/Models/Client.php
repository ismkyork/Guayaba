<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use HasFactory;
    public const PLAN_ESENCIAL = 'esencial';
    public const PLAN_PRO = 'pro';

    // Los campos que se pueden llenar desde el Frontend
    protected $fillable = [
        'user_id',
        'plan_type',
        'stripe_customer_id',
        'paypal_subscription_id',
        'client_type',
        'company_name',
        'industry',
        'description',
    ];

    /**
     * Relación Inversa: Un perfil de cliente le pertenece a un (1) Usuario.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    /**
     * Relación: Un cliente puede tener múltiples proyectos publicados.
     */
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class, 'client_id');
    }

    /**
     * Verifica si el cliente tiene activa la membresía Pro.
     */
    public function isPro(): bool
    {
        return $this->plan_type === self::PLAN_PRO;
    }
    /**
     * Devuelve los beneficios y restricciones activas según el nivel del cliente.
     */
    public function getPlanCapabilities(): array
    {
        $isPro = $this->isPro();

        return [
            'plan_type' => $this->plan_type ?? self::PLAN_ESENCIAL,
            'is_pro' => $isPro,
            'can_publish_technical_details' => $isPro, // Despliegue completo bajo NDA
            'max_visible_squad_portfolio' => $isPro ? null : 1, // null = ilimitado, 1 = restringido
            'can_use_direct_chat' => $isPro, // Comunicación directa en tiempo real
            'full_ai_contract' => $isPro, // Contrato completo vs solo preámbulo
            'can_use_escrow' => $isPro, // Pasarela de pagos segura por hitos
        ];
    }
}
