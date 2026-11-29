<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Sign In to CargoTrace');
    }

    public function test_users_can_authenticate_using_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'operator_test@cargotrace.com',
            'password' => Hash::make('secret123'),
            'role' => 'operator',
        ]);

        $response = $this->post('/login', [
            'email' => 'operator_test@cargotrace.com',
            'password' => 'secret123',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect('/dashboard');
    }

    public function test_users_cannot_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create([
            'email' => 'operator_test@cargotrace.com',
            'password' => Hash::make('secret123'),
        ]);

        $this->post('/login', [
            'email' => 'operator_test@cargotrace.com',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_unauthenticated_users_are_redirected_to_login(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');

        $responseShipments = $this->get('/shipments');
        $responseShipments->assertRedirect('/login');
    }
}
