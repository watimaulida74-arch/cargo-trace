<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ShipmentService
{
    protected AuditService $auditService;
    protected EtaService $etaService;

    public function __construct(AuditService $auditService, EtaService $etaService)
    {
        $this->auditService = $auditService;
        $this->etaService = $etaService;
    }

    /**
     * Allowed status transitions state machine (Slide 6).
     */
    protected array $allowedTransitions = [
        'CREATED' => ['BOOKED', 'CANCELLED'],
        'BOOKED' => ['PICKED_UP', 'CANCELLED'],
        'PICKED_UP' => ['IN_TRANSIT', 'EXCEPTION', 'CANCELLED'],
        'IN_TRANSIT' => ['DELIVERED', 'EXCEPTION', 'CANCELLED'],
        'EXCEPTION' => ['IN_TRANSIT', 'DELIVERED', 'CANCELLED'],
        'DELIVERED' => [], // Terminal state!
        'CANCELLED' => [], // Terminal state!
    ];

    /**
     * Check if status transition is valid.
     */
    public function isValidTransition(string $currentStatus, string $newStatus): bool
    {
        if ($currentStatus === $newStatus) {
            return true;
        }

        return isset($this->allowedTransitions[$currentStatus]) &&
               in_array($newStatus, $this->allowedTransitions[$currentStatus], true);
    }

    /**
     * Create a new shipment with atomic transaction and audit log.
     */
    public function createShipment(array $data, User $actor): Shipment
    {
        return DB::transaction(function () use ($data, $actor) {
            if (empty($data['shipment_number'])) {
                $data['shipment_number'] = $this->generateShipmentNumber();
            }

            if (empty($data['current_status'])) {
                $data['current_status'] = 'CREATED';
            }

            if (empty($data['estimated_arrival']) && !empty($data['expected_arrival'])) {
                $data['estimated_arrival'] = $data['expected_arrival'];
            }

            // Calculate delay status if ETA is supplied
            if (!empty($data['estimated_arrival']) && !empty($data['expected_arrival'])) {
                $delayData = $this->etaService->calculateDelay(
                    $data['expected_arrival'],
                    $data['estimated_arrival']
                );
                $data['is_delayed'] = $delayData['is_delayed'];
                $data['delay_hours'] = $delayData['delay_hours'];
                $data['delay_severity'] = $delayData['delay_severity'];
            }

            $items = $data['items'] ?? [];
            unset($data['items']);

            $shipment = Shipment::create($data);

            if (!empty($items)) {
                foreach ($items as $item) {
                    $shipment->items()->create($item);
                }
            }

            $this->auditService->log(
                $actor->id,
                'SHIPMENT_CREATED',
                'Shipment',
                $shipment->id,
                null,
                $shipment->toArray()
            );

            return $shipment->load(['customer', 'carrier', 'origin', 'destination', 'items']);
        });
    }

    /**
     * Update shipment status with validation.
     */
    public function updateStatus(Shipment $shipment, string $newStatus, User $actor, ?string $reason = null): Shipment
    {
        if ($shipment->isTerminal()) {
            throw new InvalidArgumentException("Cannot change status from terminal state: {$shipment->current_status}");
        }

        if (!$this->isValidTransition($shipment->current_status, $newStatus)) {
            throw new InvalidArgumentException("Invalid status transition from {$shipment->current_status} to {$newStatus}");
        }

        $oldStatus = $shipment->current_status;

        $shipment->current_status = $newStatus;
        $shipment->save();

        $this->auditService->log(
            $actor->id,
            'SHIPMENT_STATUS_TRANSITION',
            'Shipment',
            $shipment->id,
            ['current_status' => $oldStatus],
            ['current_status' => $newStatus, 'reason' => $reason]
        );

        return $shipment;
    }

    /**
     * Generate unique shipment tracking number.
     */
    public function generateShipmentNumber(): string
    {
        $year = date('Y');
        $random = strtoupper(bin2hex(random_bytes(2)));
        $seq = rand(1000, 9999);
        return "CT-{$year}-{$seq}{$random}";
    }
}
