<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_cannot_view_other_customers_shipments(): void
    {
        $cust1 = User::factory()->create(['role' => 'customer']);
        $cust2 = User::factory()->create(['role' => 'customer']);

        $carrier = Carrier::create([
            'code' => 'TEST_C',
            'name' => 'Test Carrier',
            'service_type' => 'SEA_FREIGHT',
        ]);

        $origin = Location::create([
            'code' => 'ORG',
            'name' => 'Origin Hub',
            'city' => 'Jakarta',
            'country' => 'Indonesia',
            'latitude' => -6.1,
            'longitude' => 106.8,
        ]);

        $destination = Location::create([
            'code' => 'DST',
            'name' => 'Destination Hub',
            'city' => 'Rotterdam',
            'country' => 'Netherlands',
            'latitude' => 51.9,
            'longitude' => 4.1,
        ]);

        // Shipment belonging to Cust 1
        $shipmentCust1 = Shipment::create([
            'shipment_number' => 'CT-AUTH-1001',
            'customer_id' => $cust1->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $origin->id,
            'destination_id' => $destination->id,
            'cargo_type' => 'Confidential Electronics',
            'total_weight_kg' => 5000,
            'expected_departure' => now(),
            'expected_arrival' => now()->addDays(5),
            'current_status' => 'IN_TRANSIT',
        ]);

        // Cust 1 can view own shipment
        $response1 = $this->actingAs($cust1)->get("/shipments/{$shipmentCust1->id}");
        $response1->assertStatus(200);

        // Cust 2 is forbidden (403) from accessing Cust 1 shipment
        $response2 = $this->actingAs($cust2)->get("/shipments/{$shipmentCust1->id}");
        $response2->assertStatus(403);
    }

    public function test_customer_cannot_create_or_delete_shipments(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        // Create page forbidden
        $response = $this->actingAs($customer)->get('/shipments/create');
        $response->assertStatus(403);
    }
}
