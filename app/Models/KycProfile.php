<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
}
