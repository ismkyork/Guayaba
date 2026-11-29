<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Client;
use App\Models\Skill;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            SkillSeeder::class,
        ]);

        // 1. Obtener Roles Básicos (creados por RoleSeeder o crearlos si no existen)
        $roleAdmin  = DB::table('roles')->where('name', 'admin')->value('id') ?? DB::table('roles')->insertGetId(['name' => 'admin']);
        $roleClient = DB::table('roles')->where('name', 'client')->value('id') ?? DB::table('roles')->insertGetId(['name' => 'client']);
        $roleSquad  = DB::table('roles')->where('name', 'squad_member')->value('id') ?? DB::table('roles')->insertGetId(['name' => 'squad_member']);

        // 2. Administrador Principal
        User::create([
            'name'              => 'Admin',
            'last_name'         => 'Root',
            'email'             => 'admin@admin.com',
            'email_verified_at' => now(),
            'password'          => Hash::make('password'),
            'kyc_verified'      => true,
            'kyc_status'        => 'verified',
            'role_id'           => $roleAdmin,
        ]);

        // 3. Cliente Principal con datos legales completos y Wallet
        $demoClientUser = User::create([
            'name'              => 'Carlos',
            'last_name'         => 'Mendoza',
            'email'             => 'cliente@guayaba.com',
            'email_verified_at' => now(),
            'password'          => Hash::make('password'),
            'kyc_verified'      => true,
            'kyc_status'        => 'verified',
            'role_id'           => $roleClient,
        ]);

        $demoClient = Client::create([
            'user_id'      => $demoClientUser->id,
            'client_type'  => 'company',
            'company_name' => 'Inversiones Guayaba Tech C.A.',
            'nationality'  => 'Venezolana',
            'address'      => 'Av. Francisco de Miranda, Torre Empresarial, Piso 4, Caracas',
            'id_document'  => 'J-40123456-7',
            'industry'     => 'Tecnología y Comercio Electrónico',
            'description'  => 'Empresa tecnológica enfocada en soluciones digitales.',
        ]);

        $demoClient->wallet()->firstOrCreate([], [
            'balance_available' => 10000,
            'balance_held'      => 0,
        ]);

        // 4. Trabajador 1: Líder de Squad con KYC verificado y Wallet
        $demoLeader = User::create([
            'name'              => 'Sofía',
            'last_name'         => 'Ramírez',
            'email'             => 'lider@guayaba.com',
            'email_verified_at' => now(),
            'password'          => Hash::make('password'),
            'kyc_verified'      => true,
            'kyc_status'        => 'verified',
            'role_id'           => $roleSquad,
        ]);

        // 5. Trabajador 2: Desarrollador Miembro con KYC verificado y Wallet
        $demoMember = User::create([
            'name'              => 'Diego',
            'last_name'         => 'Herrera',
            'email'             => 'dev@guayaba.com',
            'email_verified_at' => now(),
            'password'          => Hash::make('password'),
            'kyc_verified'      => true,
            'kyc_status'        => 'verified',
            'role_id'           => $roleSquad,
        ]);

        foreach ([$demoLeader, $demoMember] as $index => $demoDev) {
            DB::table('wallets')->insert([
                'walletable_type'   => User::class,
                'walletable_id'     => $demoDev->id,
                'balance_available' => 0,
                'balance_held'      => 0,
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);

            DB::table('kyc_profiles')->insert([
                'user_id'             => $demoDev->id,
                'birth_date'          => $index === 0 ? '1997-04-18' : '1999-08-22',
                'domicile'            => $index === 0 ? 'Av. Libertador, Edificio Centro, Piso 3' : 'Av. Andrés Bello, Residencias Parque, Apto 5B',
                'city'                => 'Caracas',
                'postal_code'         => '1050',
                'document_type'       => 'V',
                'document_number'     => $index === 0 ? '26489123' : '27914562',
                'document_photo_path' => 'kyc/demo_dev_doc.jpg',
                'face_photo_path'     => 'kyc/demo_dev_face.jpg',
                'created_at'          => now(),
                'updated_at'          => now(),
            ]);
        }

        // 6. Squad integrando al Líder + el Trabajador Miembro
        $demoSquadId = DB::table('squads')->insertGetId([
            'leader_user_id'   => $demoLeader->id,
            'squad_name'       => 'Guayaba Core Squad',
            'specialty'        => 'Desarrollo Web Full-Stack (Laravel & Vue)',
            'description'      => 'Escuadrón especializado en arquitecturas web modernas, APIs y plataformas SaaS.',
            'reputation_score' => 4.90,
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        DB::table('squad_user')->insert([
            [
                'squad_id'   => $demoSquadId,
                'user_id'    => $demoLeader->id,
                'accepted'   => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'squad_id'   => $demoSquadId,
                'user_id'    => $demoMember->id,
                'accepted'   => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        DB::table('wallets')->insert([
            'walletable_type'   => 'App\Models\Squad',
            'walletable_id'     => $demoSquadId,
            'balance_available' => 0,
            'balance_held'      => 0,
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        // 7. Un proyecto abierto listo en el Marketplace para postular y probar el flujo completo
        $demoProjectId = DB::table('projects')->insertGetId([
            'client_id'             => $demoClient->id,
            'title'                 => 'Portal Corporativo de Comercio Electrónico',
            'general_objective'     => 'Desarrollar una plataforma web corporativa con catálogo de productos, gestión de inventario y reportes administrativos.',
            'detailed_requirements' => 'Arquitectura en Laravel y Vue 3 con autenticación por roles, panel de métricas en tiempo real, gestión de pedidos y respaldo automatizado en base de datos.',
            'complexity_score'      => 40,
            'budget_range'          => '2000-3500',
            'status'                => 'open',
            'created_at'            => now(),
            'updated_at'            => now(),
        ]);

        $skillIds = Skill::take(4)->pluck('id');
        foreach ($skillIds as $skillId) {
            DB::table('project_skill')->insert([
                'project_id' => $demoProjectId,
                'skill_id'   => $skillId,
            ]);
        }

        $this->command->info('Base de datos limpia: 1 Admin, 1 Cliente, 1 Squad (Líder + Miembro) y 1 Proyecto abierto.');
    }
}