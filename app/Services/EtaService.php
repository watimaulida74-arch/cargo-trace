<?php

namespace App\Services;

use Carbon\Carbon;

class EtaService
{
    /**
     * Group scenarios presets (Slide 23)
     */
    protected array $groupScenarios = [
        'GROUP_A' => [
            'name' => 'Group A (Southeast Asia -> Europe)',
            'delay_threshold' => 12.0,
            'primary_exception' => 'CUSTOMS_HOLD',
            'kpi' => 'on_time_delivery_rate',
        ],
        'GROUP_B' => [
            'name' => 'Group B (Asia -> North America)',
            'delay_threshold' => 18.0,
            'primary_exception' => 'WEATHER_DELAY',
            'kpi' => 'average_delay_duration',
        ],
        'GROUP_C' => [
            'name' => 'Group C (Southeast Asia -> Australia)',
            'delay_threshold' => 24.0,
            'primary_exception' => 'DOCUMENTATION_ISSUE',
            'kpi' => 'exception_resolution_time',
        ],
    ];

    /**
     * Get active threshold configuration.
     */
    public function getActiveThresholds(): array
    {
        $scenario = env('CARGOTRACE_ACTIVE_SCENARIO', 'GROUP_A');
        $scenarioConfig = $this->groupScenarios[$scenario] ?? $this->groupScenarios['GROUP_A'];

        return [
            'scenario' => $scenario,
            'scenario_name' => $scenarioConfig['name'],
            'group_threshold' => $scenarioConfig['delay_threshold'],
            'low' => (float) env('DELAY_THRESHOLD_LOW', 6.0),
            'medium' => (float) env('DELAY_THRESHOLD_MEDIUM', $scenarioConfig['delay_threshold']),
            'high' => (float) env('DELAY_THRESHOLD_HIGH', 24.0),
        ];
    }

    /**
     * Calculate delay duration, delay flag, and severity.
     * Deterministic, explainable, and testable (Slide 8).
     */
    public function calculateDelay($expectedArrival, $estimatedArrival): array
    {
        $expected = $expectedArrival instanceof Carbon ? $expectedArrival : Carbon::parse($expectedArrival);
        $estimated = $estimatedArrival instanceof Carbon ? $estimatedArrival : Carbon::parse($estimatedArrival);

        $thresholds = $this->getActiveThresholds();

        if ($estimated->greaterThan($expected)) {
            // Difference in minutes converted to precise fractional hours
            $diffMinutes = $expected->diffInMinutes($estimated, false);
            $delayHours = round(abs($diffMinutes) / 60, 2);

            $severity = 'LOW';
            if ($delayHours > $thresholds['high']) {
                $severity = 'HIGH';
            } elseif ($delayHours > $thresholds['medium']) {
                $severity = 'MEDIUM';
            } elseif ($delayHours > $thresholds['low']) {
                $severity = 'LOW';
            } else {
                $severity = 'LOW';
            }

            return [
                'is_delayed' => true,
                'delay_hours' => $delayHours,
                'delay_severity' => $severity,
                'reason' => "Estimated arrival ({$estimated->toIso8601String()}) is {$delayHours} hours past expected arrival ({$expected->toIso8601String()})",
                'threshold_applied' => $thresholds,
            ];
        }

        return [
            'is_delayed' => false,
            'delay_hours' => 0.0,
            'delay_severity' => 'NONE',
            'reason' => 'Shipment is strictly on schedule or ahead of schedule.',
            'threshold_applied' => $thresholds,
        ];
    }
}
