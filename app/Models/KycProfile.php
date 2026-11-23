<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KycProfile extends Model
{
    protected $fillable = [
        'user_id',
        'birth_date',
        'domicile',
        'city',
        'postal_code',
        'document_type',
        'document_number',
        'document_photo_path',
        'face_photo_path',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
        ];
    }
    /**
     * Usuario propietario del perfil KYC.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
