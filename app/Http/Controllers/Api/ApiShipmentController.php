<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ShipmentStoreRequest;
use App\Http\Requests\ShipmentUpdateRequest;
use App\Http\Requests\TrackingEventStoreRequest;
use App\Models\Shipment;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use App\Services\EtaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class ApiShipmentController extends Controller
{
    protected ShipmentService $shipmentService;
    protected TrackingService $trackingService;
    protected EtaService $etaService;

    public function __construct(
        ShipmentService $shipmentService,
        TrackingService $trackingService,
        EtaService $etaService
    ) {
        $this->shipmentService = $shipmentService;
        $this->trackingService = $trackingService;
        $this->etaService = $etaService;
    }

    /**
     * List shipments with server-side filtering, sorting, and pagination.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = Shipment::with(['customer:id,name,email', 'carrier:id,code,name', 'origin:id,code,name,city,country', 'destination:id,code,name,city,country']);

        // Authorization rule (Slide 13): Customer only sees own shipments
        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        // Search by shipment number or cargo type
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('shipment_number', 'like', "%{$s}%")
                  ->orWhere('cargo_type', 'like', "%{$s}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('current_status', $request->status);
        }

        // Filter by carrier
        if ($request->filled('carrier_id')) {
            $query->where('carrier_id', $request->carrier_id);
        }

        // Filter by origin / destination
        if ($request->filled('origin_id')) {
            $query->where('origin_id', $request->origin_id);
        }
        if ($request->filled('destination_id')) {
            $query->where('destination_id', $request->destination_id);
        }

        // Filter by delay
        if ($request->filled('is_delayed')) {
            $query->where('is_delayed', filter_var($request->is_delayed, FILTER_VALIDATE_BOOLEAN));
        }

        // Date range
        if ($request->filled('date_from')) {
            $query->whereDate('expected_departure', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('expected_arrival', '<=', $request->date_to);
        }

        // Sorting
        $sortField = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $allowedSorts = ['created_at', 'expected_departure', 'expected_arrival', 'shipment_number', 'delay_hours'];
        if (in_array($sortField, $allowedSorts)) {
            $query->orderBy($sortField, $sortOrder === 'asc' ? 'asc' : 'desc');
        }

        $perPage = min((int) $request->get('per_page', 10), 100);
        $shipments = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $shipments->items(),
            'meta' => [
                'current_page' => $shipments->currentPage(),
                'last_page' => $shipments->lastPage(),
                'per_page' => $shipments->perPage(),
                'total' => $shipments->total(),
            ],
        ], 200);
    }

    /**
     * Create a new shipment.
     */
    public function store(ShipmentStoreRequest $request): JsonResponse
    {
        try {
            $shipment = $this->shipmentService->createShipment($request->validated(), $request->user());

            return response()->json([
                'success' => true,
                'message' => 'Shipment created successfully',
                'data' => $shipment,
            ], 201);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create shipment: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Show single shipment with full details, items, timeline, and exceptions.
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $shipment = Shipment::with([
            'customer:id,name,email,company_name,phone',
            'carrier',
            'origin',
            'destination',
            'currentLocation',
            'items',
            'trackingEvents.location',
            'trackingEvents.creator:id,name',
            'exceptions.reporter:id,name',
            'exceptions.resolver:id,name',
        ])->find($id);

        if (!$shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Shipment not found',
            ], 404);
        }

        $user = $request->user();
        if ($user->isCustomer() && $shipment->customer_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden: You do not have permission to view this shipment',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $shipment,
        ], 200);
    }

    /**
     * Update shipment.
     */
    public function update(ShipmentUpdateRequest $request, int $id): JsonResponse
    {
        $shipment = Shipment::find($id);
        if (!$shipment) {
            return response()->json(['success' => false, 'message' => 'Shipment not found'], 404);
        }

        $validated = $request->validated();

        if (isset($validated['current_status']) && $validated['current_status'] !== $shipment->current_status) {
            try {
                $this->shipmentService->updateStatus($shipment, $validated['current_status'], $request->user());
            } catch (Throwable $e) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
        }

        // Recalculate delay if estimated arrival updated
        if (isset($validated['estimated_arrival'])) {
            $delay = $this->etaService->calculateDelay(
                $validated['expected_arrival'] ?? $shipment->expected_arrival,
                $validated['estimated_arrival']
            );
            $validated['is_delayed'] = $delay['is_delayed'];
            $validated['delay_hours'] = $delay['delay_hours'];
            $validated['delay_severity'] = $delay['delay_severity'];
        }

        $shipment->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Shipment updated successfully',
            'data' => $shipment->fresh(['carrier', 'origin', 'destination', 'currentLocation']),
        ], 200);
    }

    /**
     * Delete shipment.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        if (!$user->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Forbidden: Only administrators can delete shipments'], 403);
        }

        $shipment = Shipment::find($id);
        if (!$shipment) {
            return response()->json(['success' => false, 'message' => 'Shipment not found'], 404);
        }

        $shipment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Shipment deleted successfully (soft-deleted)',
        ], 200);
    }

    /**
     * Get tracking timeline for a shipment.
     */
    public function tracking(Request $request, int $id): JsonResponse
    {
        $shipment = Shipment::find($id);
        if (!$shipment) {
            return response()->json(['success' => false, 'message' => 'Shipment not found'], 404);
        }

        $user = $request->user();
        if ($user->isCustomer() && $shipment->customer_id !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
        }

        $timeline = $this->trackingService->getTimeline($shipment);

        return response()->json([
            'success' => true,
            'data' => [
                'shipment_id' => $shipment->id,
                'shipment_number' => $shipment->shipment_number,
                'current_status' => $shipment->current_status,
                'is_delayed' => $shipment->is_delayed,
                'events' => $timeline,
            ],
        ], 200);
    }

    /**
     * Add tracking event.
     */
    public function addTracking(TrackingEventStoreRequest $request, int $id): JsonResponse
    {
        $shipment = Shipment::find($id);
        if (!$shipment) {
            return response()->json(['success' => false, 'message' => 'Shipment not found'], 404);
        }

        try {
            $event = $this->trackingService->addEvent($shipment, $request->validated(), $request->user());

            return response()->json([
                'success' => true,
                'message' => 'Tracking event recorded successfully',
                'data' => $event->load(['location', 'creator:id,name']),
            ], 201);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
