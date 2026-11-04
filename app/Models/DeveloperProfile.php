<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeveloperProfile extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'bio',
        'main_role',
        'portfolio_url',
        'github_url',
        'linkedin_url',
        'portfolio_sections',
    ];

    protected $casts = [
        'portfolio_sections' => 'array',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
