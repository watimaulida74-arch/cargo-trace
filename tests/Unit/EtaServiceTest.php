<?php

namespace Tests\Unit;

use App\Services\EtaService;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class EtaServiceTest extends TestCase
{
    protected EtaService $etaService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->etaService = new EtaService();
    }

    public function test_shipment_is_not_delayed_when_eta_equals_or_earlier_than_expected(): void
    {
        $expected = Carbon::now()->addDays(5);
        $estimated = Carbon::now()->addDays(5);

        $result = $this->etaService->calculateDelay($expected, $estimated);

        $this->assertFalse($result['is_delayed']);
        $this->assertEquals(0.0, $result['delay_hours']);
        $this->assertEquals('NONE', $result['delay_severity']);
    }

    public function test_delay_is_calculated_correctly_when_eta_exceeds_expected(): void
    {
        $expected = Carbon::parse('2026-12-01 10:00:00');
        $estimated = Carbon::parse('2026-12-01 18:00:00'); // 8 hours delayed

        $result = $this->etaService->calculateDelay($expected, $estimated);

        $this->assertTrue($result['is_delayed']);
        $this->assertEquals(8.0, $result['delay_hours']);
        $this->assertNotEmpty($result['reason']);
    }

    public function test_delay_severity_thresholds_categorization(): void
    {
        $base = Carbon::parse('2026-12-01 12:00:00');

        // Low delay (3 hours <= 6h)
        $resLow = $this->etaService->calculateDelay($base, (clone $base)->addHours(3));
        $this->assertEquals('LOW', $resLow['delay_severity']);

        // Medium delay (14 hours between 12h and 24h)
        $resMedium = $this->etaService->calculateDelay($base, (clone $base)->addHours(14));
        $this->assertEquals('MEDIUM', $resMedium['delay_severity']);

        // High delay (> 24 hours)
        $resHigh = $this->etaService->calculateDelay($base, (clone $base)->addHours(30));
        $this->assertEquals('HIGH', $resHigh['delay_severity']);
    }
}
