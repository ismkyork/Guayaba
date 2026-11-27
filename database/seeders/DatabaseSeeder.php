<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Client;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(SkillSeeder::class);

        // 1. Crear Roles Básicos en la base de datos
        $roleAdmin = DB::table('roles')->insertGetId(['name' => 'admin']);
        $roleClient = DB::table('roles')->insertGetId(['name' => 'client']);
        $roleSquad = DB::table('roles')->insertGetId(['name' => 'squad_member']);

        // Crear admin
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

        // =========================================================================
        // CUENTAS PRECARGADAS PARA LA DEMO EN VIVO
        // =========================================================================

        // A. Cliente Demo con datos legales completos y Wallet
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
            'description'  => 'Empresa tecnológica enfocada en soluciones digitales para la demostración en vivo.',
        ]);

        $demoClient->wallet()->firstOrCreate([], [
            'balance_available' => 10000,
            'balance_held'      => 0,
        ]);

        // B. Líder de Squad Demo con KYC verificado y Wallet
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

        // C. Desarrollador Miembro Demo con KYC verificado y Wallet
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

        // D. Squad Demo integrando al Líder y al Desarrollador Miembro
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
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'squad_id'   => $demoSquadId,
                'user_id'    => $demoMember->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        DB::table('wallets')->insert([
            'walletable_type'   => 'App\Models\Squad',
            'walletable_id'     => $demoSquadId,
            'balance_available' => 2500,
            'balance_held'      => 0,
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        // E. Proyecto histórico completado del Cliente Demo (para que el dashboard y el squad inicien con historial real)
        $demoCompletedProjectId = DB::table('projects')->insertGetId([
            'client_id'             => $demoClient->id,
            'title'                 => 'Portal Corporativo de Comercio Electrónico',
            'general_objective'     => 'Desarrollar una plataforma web corporativa con catálogo de productos, gestión de inventario y reportes administrativos.',
            'detailed_requirements' => 'Arquitectura en Laravel y Vue 3 con autenticación por roles, panel de métricas en tiempo real, gestión de pedidos y respaldo automatizado en base de datos.',
            'complexity_score'      => 68,
            'budget_range'          => '3000-5000',
            'status'                => 'completed',
            'created_at'            => now()->subDays(50),
            'updated_at'            => now()->subDays(5),
        ]);

        DB::table('project_matches')->insert([
            'squad_id'               => $demoSquadId,
            'project_id'             => $demoCompletedProjectId,
            'is_liked'               => true,
            'status'                 => 'contract_signed',
            'client_accepted'        => true,
            'squad_accepted'         => true,
            'negotiation_started_at' => now()->subDays(48),
            'proposed_price'         => 3500.00,
            'proposed_duration_days' => 45,
            'created_at'             => now()->subDays(48),
            'updated_at'             => now()->subDays(45),
        ]);

        $demoMilestones = [
            [
                'title'       => '1. Diseño UI/UX y Arquitectura',
                'description' => 'Prototipado de vistas principales, modelo entidad-relación y configuración base.',
                'amount'      => 1000.00,
                'due_date'    => now()->subDays(35)->format('Y-m-d'),
            ],
            [
                'title'       => '2. Desarrollo Backend y Catálogo',
                'description' => 'Implementación de API, gestión de inventario y panel administrativo.',
                'amount'      => 1500.00,
                'due_date'    => now()->subDays(18)->format('Y-m-d'),
            ],
            [
                'title'       => '3. Pruebas QA y Despliegue',
                'description' => 'Validación integral de flujos, correcciones finales y puesta en producción.',
                'amount'      => 1000.00,
                'due_date'    => now()->subDays(5)->format('Y-m-d'),
            ],
        ];

        foreach ($demoMilestones as $hito) {
            DB::table('milestones')->insert([
                'project_id'  => $demoCompletedProjectId,
                'title'       => $hito['title'],
                'description' => $hito['description'],
                'amount'      => $hito['amount'],
                'status'      => 'completed',
                'due_date'    => $hito['due_date'],
                'created_at'  => now()->subDays(45),
                'updated_at'  => now()->subDays(5),
            ]);
        }

        DB::table('review')->insert([
            'project_id'  => $demoCompletedProjectId,
            'reviewer_id' => $demoClientUser->id,
            'reviewed_id' => $demoLeader->id,
            'rating'      => 5,
            'comment'     => 'Excelente ejecución técnica, comunicación fluida y entregas a tiempo en cada hito.',
            'created_at'  => now()->subDays(4),
            'updated_at'  => now()->subDays(4),
        ]);

        // =========================================================================
        // DATOS ALEATORIOS PARA POBLAR MARKETPLACE Y DASHBOARDS
        // =========================================================================

        // 2. Crear Clientes (Usuarios y Perfil Client)
        $clientes = [];
        for ($i = 0; $i < 10; $i++) {
            $user = User::create([
                'name'              => fake()->firstName(),
                'last_name'         => fake()->lastName(),
                'email'             => fake()->unique()->safeEmail(),
                'email_verified_at' => now(),
                'password'          => Hash::make('password'),
                'kyc_verified'      => true,
                'role_id'           => $roleClient,
                'kyc_status'        => 'verified',
            ]);

            $client = Client::create([
                'user_id'      => $user->id,
                'client_type'  => fake()->randomElement(['individual', 'company']),
                'company_name' => fake()->company(),
                'nationality'  => 'Venezolana',
                'address'      => fake()->address(),
                'id_document'  => 'V-' . fake()->unique()->numberBetween(10000000, 29999999),
                'industry'     => fake()->jobTitle(),
                'description'  => fake()->paragraph(),
            ]);

            $client->wallet()->firstOrCreate([], [
                'balance_available' => 0,
                'balance_held'      => 0,
            ]);

            $clientes[] = [
                'client_id' => $client->id,
                'user_id'   => $user->id,
            ];
        }

        // 3. Crear Desarrolladores (todos con perfil KYC)
        $desarrolladoresIds = [];
        for ($i = 0; $i < 35; $i++) {
            $user = User::create([
                'name'              => fake()->firstName(),
                'last_name'         => fake()->lastName(),
                'email'             => fake()->unique()->safeEmail(),
                'email_verified_at' => now(),
                'password'          => Hash::make('password'),
                'kyc_verified'      => true,
                'role_id'           => $roleSquad,
                'kyc_status'        => 'verified',
            ]);

            DB::table('kyc_profiles')->insert([
                'user_id'             => $user->id,
                'birth_date'          => fake()->date('Y-m-d', '-20 years'),
                'domicile'            => fake()->streetAddress(),
                'city'                => fake()->randomElement(['Caracas', 'Valencia', 'Maracaibo', 'Barquisimeto', 'La Guaira']),
                'postal_code'         => fake()->postcode(),
                'document_type'       => 'V',
                'document_number'     => (string) fake()->unique()->numberBetween(15000000, 25999999),
                'document_photo_path' => 'kyc/seed_dev_doc.jpg',
                'face_photo_path'     => 'kyc/seed_dev_face.jpg',
                'created_at'          => now(),
                'updated_at'          => now(),
            ]);

            $desarrolladoresIds[] = $user->id;
        }

        // 4. Crear Squads, Billeteras y asignar Miembros
        $squadsIds = [];
        $devsCollection = collect($desarrolladoresIds);

        for ($i = 0; $i < 8; $i++) {
            $liderId = $devsCollection->random();

            $squadId = DB::table('squads')->insertGetId([
                'leader_user_id'   => $liderId,
                'squad_name'       => fake()->unique()->company() . ' Squad',
                'specialty'        => fake()->jobTitle(),
                'reputation_score' => fake()->randomFloat(2, 3, 5),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            $squadsIds[] = $squadId;

            // Agregar el líder a la tabla pivote squad_user
            DB::table('squad_user')->insert([
                'squad_id'   => $squadId,
                'user_id'    => $liderId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Agregar de 2 a 4 miembros adicionales al Squad
            $miembrosExtra = $devsCollection
                ->reject(fn ($id) => $id === $liderId)
                ->random(rand(2, 4));

            foreach ($miembrosExtra as $miembroId) {
                try {
                    DB::table('squad_user')->insert([
                        'squad_id'   => $squadId,
                        'user_id'    => $miembroId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } catch (\Exception $e) {
                    // Ignorar si se repite por llave única
                }
            }

            // Crear la Billetera (Wallet) del Squad
            DB::table('wallets')->insert([
                'walletable_type'   => 'App\Models\Squad',
                'walletable_id'     => $squadId,
                'balance_available' => fake()->randomFloat(2, 500, 5000),
                'balance_held'      => fake()->randomFloat(2, 1000, 4000), // En Escrow
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);
        }

        // 5. Crear Proyectos, Matches y Hitos en orden cronológico y lógico
        foreach ($clientes as $clienteData) {
            for ($p = 0; $p < rand(2, 4); $p++) {
                $status = fake()->randomElement(['open', 'matched', 'in_progress', 'completed']);

                $projectId = DB::table('projects')->insertGetId([
                    'client_id'             => $clienteData['client_id'],
                    'title'                 => 'Sistema de ' . fake()->catchPhrase(),
                    'general_objective'     => fake()->paragraph(),
                    'detailed_requirements' => fake()->text(600),
                    'complexity_score'      => fake()->numberBetween(15, 95),
                    'budget_range'          => fake()->randomElement(['1000-5000', '5000-10000', '10000+']),
                    'status'                => $status,
                    'created_at'            => now(),
                    'updated_at'            => now(),
                ]);

                if ($status !== 'open') {
                    $squadGanadorId = collect($squadsIds)->random();

                    DB::table('project_matches')->insert([
                        'squad_id'               => $squadGanadorId,
                        'project_id'             => $projectId,
                        'is_liked'               => true,
                        'status'                 => 'contract_signed',
                        'client_accepted'        => true,
                        'squad_accepted'         => true,
                        'negotiation_started_at' => fake()->dateTimeBetween('-3 months', '-2 months'),
                        'proposed_price'         => fake()->randomFloat(2, 1000, 10000),
                        'proposed_duration_days' => fake()->numberBetween(15, 90),
                        'created_at'             => now(),
                        'updated_at'             => now(),
                    ]);

                    // Hitos estrictamente ordenados por fecha y coherentes con el estado del proyecto
                    $milestonesPlan = match ($status) {
                        'completed' => [
                            ['title' => '1. UI/UX Design',           'status' => 'completed', 'due_date' => now()->subDays(45)->format('Y-m-d')],
                            ['title' => '2. Desarrollo Backend',     'status' => 'completed', 'due_date' => now()->subDays(25)->format('Y-m-d')],
                            ['title' => '3. Pruebas y Despliegue',   'status' => 'completed', 'due_date' => now()->subDays(5)->format('Y-m-d')],
                        ],
                        'in_progress' => [
                            ['title' => '1. UI/UX Design',           'status' => 'completed', 'due_date' => now()->subDays(10)->format('Y-m-d')],
                            ['title' => '2. Desarrollo Backend',     'status' => fake()->randomElement(['funded', 'in_review']), 'due_date' => now()->addDays(15)->format('Y-m-d')],
                            ['title' => '3. Pruebas y Despliegue',   'status' => 'pending',   'due_date' => now()->addDays(40)->format('Y-m-d')],
                        ],
                        default => [ // matched
                            ['title' => '1. UI/UX Design',           'status' => fake()->randomElement(['pending', 'funded']), 'due_date' => now()->addDays(15)->format('Y-m-d')],
                            ['title' => '2. Desarrollo Backend',     'status' => 'pending',   'due_date' => now()->addDays(35)->format('Y-m-d')],
                            ['title' => '3. Pruebas y Despliegue',   'status' => 'pending',   'due_date' => now()->addDays(55)->format('Y-m-d')],
                        ],
                    };

                    foreach ($milestonesPlan as $hito) {
                        DB::table('milestones')->insert([
                            'project_id'  => $projectId,
                            'title'       => $hito['title'],
                            'description' => fake()->sentence(),
                            'amount'      => fake()->randomFloat(2, 500, 2000),
                            'status'      => $hito['status'],
                            'due_date'    => $hito['due_date'],
                            'created_at'  => now(),
                            'updated_at'  => now(),
                        ]);
                    }

                    if ($status === 'completed') {
                        $liderDelSquad = DB::table('squads')->where('id', $squadGanadorId)->value('leader_user_id');

                        DB::table('review')->insert([
                            'project_id'  => $projectId,
                            'reviewer_id' => $clienteData['user_id'],
                            'reviewed_id' => $liderDelSquad,
                            'rating'      => fake()->numberBetween(4, 5),
                            'comment'     => fake()->paragraph(),
                            'created_at'  => now(),
                            'updated_at'  => now(),
                        ]);
                    }
                }
            }
        }

        $this->command->info('¡Super Seeder ejecutado! La base de datos está reventando de datos listos para el Frontend.');
    }
}