<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Usuario Administrador
        User::create([
            'name' => 'Admin',
            'last_name' => 'Root',
            'email' => 'admin@guayaba.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'kyc_verified' => true,
            'role_id' => 1,
        ]);

        // 2. Usuario Cliente (Para probar proyectos)
        User::create([
            'name' => 'Empresa',
            'last_name' => 'Polar',
            'email' => 'cliente@polar.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'kyc_verified' => true,
            'role_id' => 2,
        ]);

        // 3. Usuario Programador (Para probar squads)
        User::create([
            'name' => 'Devloper',
            'last_name' => 'Backend',
            'email' => 'Devloper@dev.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'kyc_verified' => true,
            'role_id' => 3,
        ]);
    }
}