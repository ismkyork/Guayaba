<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ChatbotTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_send_message_to_chatbot()
    {
        // Crear un rol primero
        Role::create(['id' => 1, 'name' => 'client', 'description' => 'Test']);

        $user = User::factory()->create();

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'Hola, soy tu asistente técnico']
                            ]
                        ]
                    ]
                ]
            ], 200)
        ]);

        $response = $this->actingAs($user)->postJson('/chatbot/message', [
            'message' => 'Tengo un problema',
            'history' => []
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'reply' => 'Hola, soy tu asistente técnico'
        ]);
    }

    public function test_unauthenticated_user_cannot_send_message_to_chatbot()
    {
        $response = $this->postJson('/chatbot/message', [
            'message' => 'Tengo un problema',
            'history' => []
        ]);

        $response->assertStatus(401);
    }
}
