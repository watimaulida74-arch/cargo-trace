<?php

namespace Tests\Unit;

use App\Services\AuditService;
use App\Services\EtaService;
use App\Services\ShipmentService;
use PHPUnit\Framework\TestCase;

class ShipmentServiceTest extends TestCase
{
    protected ShipmentService $shipmentService;

    protected function setUp(): void
    {
        parent::setUp();
        $auditMock = $this->createMock(AuditService::class);
        $etaMock = $this->createMock(EtaService::class);
        $this->shipmentService = new ShipmentService($auditMock, $etaMock);
    }

    public function test_valid_status_transitions_are_allowed(): void
    {
        $this->assertTrue($this->shipmentService->isValidTransition('CREATED', 'BOOKED'));
        $this->assertTrue($this->shipmentService->isValidTransition('BOOKED', 'PICKED_UP'));
        $this->assertTrue($this->shipmentService->isValidTransition('PICKED_UP', 'IN_TRANSIT'));
        $this->assertTrue($this->shipmentService->isValidTransition('IN_TRANSIT', 'DELIVERED'));
        $this->assertTrue($this->shipmentService->isValidTransition('IN_TRANSIT', 'EXCEPTION'));
    }

    public function test_invalid_status_transitions_are_rejected(): void
    {
        // Cannot jump directly from CREATED to DELIVERED
        $this->assertFalse($this->shipmentService->isValidTransition('CREATED', 'DELIVERED'));

        // Cannot transition backwards from DELIVERED (terminal state)
        $this->assertFalse($this->shipmentService->isValidTransition('DELIVERED', 'IN_TRANSIT'));
        $this->assertFalse($this->shipmentService->isValidTransition('DELIVERED', 'CREATED'));

        // Cannot transition from CANCELLED
        $this->assertFalse($this->shipmentService->isValidTransition('CANCELLED', 'BOOKED'));
    }
}
