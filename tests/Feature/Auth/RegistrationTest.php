<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $this->seed(\Database\Seeders\RoleSeeder::class);

        $response = $this->post('/register', [
            'name' => 'Test User',
            'last_name' => 'Lind',
            'email' => 'testtt@example.com',
            'password' => 'AComplexPassword!2026',
            'password_confirmation' => 'AComplexPassword!2026',
            'role_id' => 2,
        ]);

        $response->assertSessionHasNoErrors();

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }
}
