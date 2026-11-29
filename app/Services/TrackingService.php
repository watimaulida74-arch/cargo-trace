<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class TrackingService
{
    protected AuditService $auditService;
    protected ShipmentService $shipmentService;

    public function __construct(AuditService $auditService, ShipmentService $shipmentService)
    {
        $this->auditService = $auditService;
        $this->shipmentService = $shipmentService;
    }

    /**
     * Add tracking event with chronological check and shipment status synchronization.
     */
    public function addEvent(Shipment $shipment, array $data, User $actor): TrackingEvent
    {
        return DB::transaction(function () use ($shipment, $data, $actor) {
            $eventTime = Carbon::parse($data['event_time'] ?? now());

            // Validate chronological order (Slide 7: "Validasi urutan waktu")
            $latestEvent = $shipment->trackingEvents()->orderBy('event_time', 'desc')->first();
            if ($latestEvent && $eventTime->lessThan($latestEvent->event_time)) {
                throw new InvalidArgumentException(
                    "Invalid event timestamp: {$eventTime->toDateTimeString()} cannot be earlier than latest recorded event ({$latestEvent->event_time->toDateTimeString()})."
                );
            }

            $status = $data['status'] ?? $shipment->current_status;

            // If a new status is provided and different, validate transition
            if ($status !== $shipment->current_status) {
                if (!$this->shipmentService->isValidTransition($shipment->current_status, $status)) {
                    throw new InvalidArgumentException(
                        "Cannot record tracking event: Invalid status transition from {$shipment->current_status} to {$status}"
                    );
                }
                $shipment->current_status = $status;
            }

            // Update current location if provided
            if (!empty($data['location_id'])) {
                $shipment->current_location_id = $data['location_id'];
            }

            $shipment->save();

            // Create tracking event (historical, non-destructive)
            $event = $shipment->trackingEvents()->create([
                'status' => $status,
                'event_type' => $data['event_type'] ?? 'STATUS_UPDATE',
                'location_id' => $data['location_id'] ?? null,
                'location_name' => $data['location_name'] ?? 'In Transit Checkpoint',
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'notes' => $data['notes'] ?? null,
                'is_exception' => !empty($data['is_exception']),
                'created_by' => $actor->id,
                'event_time' => $eventTime,
            ]);

            $this->auditService->log(
                $actor->id,
                'TRACKING_EVENT_ADDED',
                'TrackingEvent',
                $event->id,
                null,
                $event->toArray()
            );

            return $event;
        });
    }

    /**
     * Get chronologically sorted timeline.
     */
    public function getTimeline(Shipment $shipment)
    {
        return $shipment->trackingEvents()
            ->with(['location', 'creator'])
            ->orderBy('event_time', 'asc')
            ->get();
    }
}
