<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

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
        'pro_ends_at',
        'client_type',
        'company_name',
        'industry',
        'description',
        'nationality',
        'address',
        'id_document',
    ];
    protected function casts(): array
    {
        return [
            'pro_ends_at' => 'datetime',
        ];
    }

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
     * Relación polimórfica: Billetera del cliente.
     */
    public function wallet(): MorphOne
    {
        return $this->morphOne(Wallet::class, 'walletable');
    }

    /**
     * Verifica si la entidad cuenta con el Plan Pro activo y dentro de una fecha vigente.
     */
    public function isPro(): bool
    {
        if ($this->plan_type !== self::PLAN_PRO) {
            return false;
        }

        // Si tiene fecha de corte registrada y ya pasó, su periodo Pro expiró
        if ($this->pro_ends_at && $this->pro_ends_at->isPast()) {
            return false;
        }

        return true;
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

    /**
     * Comprueba si el usuario ya pagó el mes en curso y aún tiene días a favor (Periodo de Gracia).
     */
    public function hasActiveBillingCycle(): bool
    {
        return $this->pro_ends_at !== null && $this->pro_ends_at->isFuture();
    }
}
