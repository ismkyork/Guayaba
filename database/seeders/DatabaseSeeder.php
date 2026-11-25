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
        // 1. Crear Roles Básicos en la base de datos
        $roleAdmin = DB::table('roles')->insertGetId(['name' => 'admin']);
        $roleClient = DB::table('roles')->insertGetId(['name' => 'client']);
        $roleSquad = DB::table('roles')->insertGetId(['name' => 'squad_member']);

        //Crear admin
        User::create([
            'name' => 'Admin',
            'last_name' => 'Root',
            'email' => 'admin@admin.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'kyc_verified' => true,
            'kyc_status' => 'verified',
            'role_id' => $roleAdmin, 
        ]);

        // 2. Crear Clientes (Usuarios y Perfil Client)
        $clientes = [];
        for ($i = 0; $i < 10; $i++) {
            $user = User::create([
                'name' => fake()->firstName(),
                'last_name' => fake()->lastName(),
                'email' => fake()->unique()->safeEmail(),
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'kyc_verified' => true,
                'role_id' => $roleClient,
                'kyc_status' => 'verified',
            ]);

            $client = Client::create([
                'user_id' => $user->id,
                'client_type' => fake()->randomElement(['individual', 'company']),
                'company_name' => fake()->company(),
                'industry' => fake()->jobTitle(),
                'description' => fake()->paragraph(),
            ]);

            $client->wallet()->firstOrCreate([], [
                'balance_available' => 0,
                'balance_held' => 0,
            ]);

            $clientes[] = [
                'client_id' => $client->id,
                'user_id' => $user->id,
            ];
        }

        // 3. Crear Desarrolladores
        $desarrolladoresIds = [];
        for ($i = 0; $i < 35; $i++) {
            $user = User::create([
                'name' => fake()->firstName(),
                'last_name' => fake()->lastName(),
                'email' => fake()->unique()->safeEmail(),
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'kyc_verified' => true,
                'role_id' => $roleSquad,
                'kyc_status' => 'verified',
            ]);
            $desarrolladoresIds[] = $user->id;
        }

        // 4. Crear Squads, Billeteras y asignar Miembros (sin usar modelo)
        $squadsIds = [];
        $devsCollection = collect($desarrolladoresIds);

        for ($i = 0; $i < 8; $i++) {
            $liderId = $devsCollection->random();

            $squadId = DB::table('squads')->insertGetId([
                'leader_user_id' => $liderId,
                'squad_name' => fake()->unique()->company() . ' Squad',
                'specialty' => fake()->jobTitle(),
                'reputation_score' => fake()->randomFloat(2, 3, 5),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $squadsIds[] = $squadId;

            // Agregar el líder a la tabla pivote squad_user
            DB::table('squad_user')->insert([
                'squad_id' => $squadId,
                'user_id' => $liderId,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // Agregar de 2 a 4 miembros adicionales al Squad
            $miembrosExtra = $devsCollection->where('id', '!=', $liderId)->random(rand(2, 4));
            foreach ($miembrosExtra as $miembroId) {
                try {
                    DB::table('squad_user')->insert([
                        'squad_id' => $squadId,
                        'user_id' => $miembroId,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                } catch (\Exception $e) {
                    // Ignorar si por casualidad se repite (gracias a tu llave única)
                }
            }

            // Crear la Billetera (Wallet) del Squad
            DB::table('wallets')->insert([
                'walletable_type' => 'App\Models\Squad',
                'walletable_id' => $squadId,
                'balance_available' => fake()->randomFloat(2, 500, 5000),
                'balance_held' => fake()->randomFloat(2, 1000, 4000), // En Escrow
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 5. Crear Proyectos, Matches y Hitos
        foreach ($clientes as $clienteData) {
            // De 2 a 4 proyectos por cliente
            for ($p = 0; $p < rand(2, 4); $p++) {
                $status = fake()->randomElement(['open', 'matched', 'in_progress', 'completed']);

                $projectId = DB::table('projects')->insertGetId([
                    'client_id' => $clienteData['client_id'],
                    'title' => 'Sistema de ' . fake()->catchPhrase(),
                    'general_objective' => fake()->paragraph(),
                    'detailed_requirements' => fake()->text(600),
                    'budget_range' => fake()->randomElement(['1000-5000', '5000-10000', '10000+']),
                    'status' => $status,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Si el proyecto ya fue tomado (no está open)
                if ($status !== 'open') {
                    $squadGanadorId = collect($squadsIds)->random();

                    // Hacer Match en la BDD
                    DB::table('project_matches')->insert([
                        'squad_id' => $squadGanadorId,
                        'project_id' => $projectId,
                        'is_liked' => true,
                        'status' => 'contract_signed',
                        'client_accepted' => true,
                        'squad_accepted' => true,
                        'negotiation_started_at' => fake()->dateTimeBetween('-3 months', '-2 months'),
                        'proposed_price' => fake()->randomFloat(2, 1000, 10000),
                        'proposed_duration_days' => fake()->numberBetween(15, 90),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    // Crear Hitos (Milestones) para ese proyecto
                    $fases = ['1. UI/UX Design', '2. Desarrollo Backend', '3. Pruebas y Despliegue'];
                    foreach ($fases as $fase) {
                        DB::table('milestones')->insert([
                            'project_id' => $projectId,
                            'title' => $fase,
                            'description' => fake()->sentence(),
                            'amount' => fake()->randomFloat(2, 500, 2000),
                            'status' => fake()->randomElement(['pending', 'funded', 'in_review', 'completed']),
                            'due_date' => fake()->dateTimeBetween('now', '+2 months')->format('Y-m-d'),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }

                    // Dejar un Review aleatorio si el proyecto ya se terminó
                    if ($status === 'completed') {
                        $liderDelSquad = DB::table('squads')->where('id', $squadGanadorId)->value('leader_user_id');
                        
                        DB::table('review')->insert([
                            'project_id' => $projectId,
                            'reviewer_id' => $clienteData['user_id'],
                            'reviewed_id' => $liderDelSquad,
                            'rating' => fake()->numberBetween(4, 5),
                            'comment' => fake()->paragraph(),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }
        }

        $this->command->info('¡Super Seeder ejecutado! La base de datos está reventando de datos listos para el Frontend.');
    }
}