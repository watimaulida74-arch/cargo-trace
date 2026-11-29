<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ExceptionService
{
    protected AuditService $auditService;

    public function __construct(AuditService $auditService)
    {
        $this->auditService = $auditService;
    }

    /**
     * Raise a new shipment exception.
     */
    public function raiseException(Shipment $shipment, array $data, User $actor): ShipmentException
    {
        return DB::transaction(function () use ($shipment, $data, $actor) {
            $validTypes = [
                'CUSTOMS_HOLD',
                'WEATHER_DELAY',
                'PORT_CONGESTION',
                'DAMAGED',
                'MISROUTED',
                'DOCUMENTATION_ISSUE'
            ];

            if (!in_array($data['exception_type'], $validTypes)) {
                throw new InvalidArgumentException("Invalid exception type: {$data['exception_type']}");
            }

            $exception = $shipment->exceptions()->create([
                'exception_type' => $data['exception_type'],
                'severity' => $data['severity'] ?? 'MEDIUM',
                'status' => 'OPEN',
                'description' => $data['description'],
                'reported_by' => $actor->id,
                'detected_at' => $data['detected_at'] ?? now(),
            ]);

            // Set shipment status to EXCEPTION if not terminal
            if (!$shipment->isTerminal()) {
                $shipment->current_status = 'EXCEPTION';
                $shipment->save();
            }

            // Also record a tracking event for transparency
            $shipment->trackingEvents()->create([
                'status' => 'EXCEPTION',
                'event_type' => $data['exception_type'],
                'location_id' => $shipment->current_location_id,
                'location_name' => 'Exception Incident Point',
                'latitude' => null,
                'longitude' => null,
                'notes' => "[{$data['exception_type']} - Severity: {$exception->severity}] " . $data['description'],
                'is_exception' => true,
                'created_by' => $actor->id,
                'event_time' => $exception->detected_at,
            ]);

            // Notify Customer (Slide 10)
            if ($shipment->customer_id) {
                Notification::create([
                    'user_id' => $shipment->customer_id,
                    'title' => "Incident Alert: Shipment #{$shipment->shipment_number}",
                    'message' => "An exception ({$exception->exception_type}) was flagged on your shipment. Our logistics team is investigating.",
                    'type' => 'EXCEPTION_ALERT',
                    'shipment_id' => $shipment->id,
                    'metadata' => [
                        'exception_id' => $exception->id,
                        'severity' => $exception->severity,
                    ],
                ]);
            }

            $this->auditService->log(
                $actor->id,
                'EXCEPTION_RAISED',
                'ShipmentException',
                $exception->id,
                null,
                $exception->toArray()
            );

            return $exception;
        });
    }

    /**
     * Update exception status (e.g. OPEN -> INVESTIGATING -> RESOLVED).
     */
    public function updateException(ShipmentException $exception, array $data, User $actor): ShipmentException
    {
        return DB::transaction(function () use ($exception, $data, $actor) {
            $oldValues = $exception->toArray();

            if (isset($data['status'])) {
                $exception->status = $data['status'];
                if ($data['status'] === 'RESOLVED') {
                    $exception->resolved_by = $actor->id;
                    $exception->resolved_at = now();
                    if (!empty($data['resolution_notes'])) {
                        $exception->resolution_notes = $data['resolution_notes'];
                    }

                    // If all exceptions on shipment are resolved, return status to IN_TRANSIT
                    $shipment = $exception->shipment;
                    $remainingOpen = $shipment->exceptions()
                        ->where('id', '!=', $exception->id)
                        ->whereIn('status', ['OPEN', 'INVESTIGATING'])
                        ->count();

                    if ($remainingOpen === 0 && $shipment->current_status === 'EXCEPTION') {
                        $shipment->current_status = 'IN_TRANSIT';
                        $shipment->save();
                    }
                }
            }

            if (isset($data['resolution_notes'])) {
                $exception->resolution_notes = $data['resolution_notes'];
            }

            $exception->save();

            $this->auditService->log(
                $actor->id,
                'EXCEPTION_UPDATED',
                'ShipmentException',
                $exception->id,
                $oldValues,
                $exception->toArray()
            );

            return $exception;
        });
    }
}
