<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectCreationTest extends TestCase
{
    use RefreshDatabase; 

    public function test_un_cliente_puede_crear_un_proyecto()
    {
        // 1. PREPARAMOS EL ESCENARIO
        
        DB::table('roles')->insert([
            'id' => 2,
            'name' => 'client'
        ]);

        $user = User::factory()->create([
            'id' => 2,
            'name' => 'Empresa',
            'last_name' => 'Polar',
            'email' => 'cliente@polar.com',
            'role_id' => 2, 
            'kyc_verified' => 1,
            'kyc_status' => 'none'
        ]);

        // Creamos el perfil de cliente para este usuario
        DB::table('clients')->insert([
            'id' => 2, 
            'user_id' => $user->id, 
        ]);

        // 2. EJECUTAMOS LA ACCIÓN
        $response = $this->actingAs($user)->post('/projects', [
            'title' => 'App para pasear perros',
            'general_objective' => 'Quiero una app tipo Uber pero para conectar dueños de perros con paseadores locales.',
            'status' => 'open'
        ]);

        // 3. VERIFICAMOS EL RESULTADO
        $response->assertRedirect(route('projects.index'));
        $response->assertSessionHasNoErrors();

        // 4. VERIFICAMOS LA BASE DE DATOS
        $this->assertDatabaseHas('projects', [
            'title' => 'App para pasear perros',
            'client_id' => 2, 
            'status' => 'open'
        ]);
    } // ¡Esta es la llave que cierra la función!
} // ¡Esta es la llave que cierra la clase!