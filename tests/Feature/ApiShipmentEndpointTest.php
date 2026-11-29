<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiShipmentEndpointTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_shipments_requires_authentication(): void
    {
        $response = $this->getJson('/api/shipments');
        $response->assertStatus(401)
                 ->assertJson([
                     'success' => false,
                     'message' => 'Unauthenticated'
                 ]);
    }

    public function test_authenticated_operator_can_list_shipments(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        Sanctum::actingAs($operator, ['*']);

        $response = $this->getJson('/api/shipments');
        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'data',
                     'meta' => ['current_page', 'last_page', 'total']
                 ]);
    }

    public function test_api_validation_error_returns_status_422(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        Sanctum::actingAs($operator, ['*']);

        // Missing required fields
        $response = $this->postJson('/api/shipments', []);

        $response->assertStatus(422)
                 ->assertJsonStructure([
                     'success',
                     'message',
                     'errors'
                 ]);
    }

    public function test_non_existing_shipment_returns_404(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        Sanctum::actingAs($operator, ['*']);

        $response = $this->getJson('/api/shipments/99999');
        $response->assertStatus(404)
                 ->assertJson([
                     'success' => false,
                     'message' => 'Shipment not found'
                 ]);
    }
}
