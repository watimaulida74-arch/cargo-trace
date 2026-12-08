<?php

namespace App\Http\Controllers;

use App\Http\Requests\ShipmentStoreRequest;
use App\Http\Requests\ShipmentUpdateRequest;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Services\EtaService;
use App\Services\ExternalApiService;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use Illuminate\Http\Request;
use Throwable;

class ShipmentController extends Controller
{
    protected ShipmentService $shipmentService;
    protected TrackingService $trackingService;
    protected EtaService $etaService;
    protected ExternalApiService $externalApiService;

    public function __construct(
        ShipmentService $shipmentService,
        TrackingService $trackingService,
        EtaService $etaService,
        ExternalApiService $externalApiService
    ) {
        $this->shipmentService = $shipmentService;
        $this->trackingService = $trackingService;
        $this->etaService = $etaService;
        $this->externalApiService = $externalApiService;
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Shipment::with(['customer', 'carrier', 'origin', 'destination', 'currentLocation']);

        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        // Search
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('shipment_number', 'like', "%{$s}%")
                  ->orWhere('cargo_type', 'like', "%{$s}%");
            });
        }

        // Filters
        if ($request->filled('status')) {
            $query->where('current_status', $request->status);
        }
        if ($request->filled('carrier_id')) {
            $query->where('carrier_id', $request->carrier_id);
        }
        if ($request->filled('origin_id')) {
            $query->where('origin_id', $request->origin_id);
        }
        if ($request->filled('destination_id')) {
            $query->where('destination_id', $request->destination_id);
        }
        if ($request->filled('is_delayed')) {
            $query->where('is_delayed', $request->is_delayed == '1');
        }
        if ($request->filled('date_from')) {
            $query->whereDate('expected_departure', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('expected_arrival', '<=', $request->date_to);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $shipments = $query->paginate(10)->withQueryString();

        $carriers = Carrier::where('status', 'ACTIVE')->get();
        $locations = Location::all();

        return view('shipments.index', compact('shipments', 'carriers', 'locations'));
    }

    public function create()
    {
        $this->authorizeAction();

        $customers = User::where('role', 'customer')->get();
        $carriers = Carrier::where('status', 'ACTIVE')->get();
        $locations = Location::all();

        return view('shipments.create', compact('customers', 'carriers', 'locations'));
    }

    public function store(ShipmentStoreRequest $request)
    {
        $this->authorizeAction();

        try {
            $shipment = $this->shipmentService->createShipment($request->validated(), auth()->user());
            return redirect()->route('shipments.show', $shipment->id)
                ->with('success', "Shipment #{$shipment->shipment_number} created successfully.");
        } catch (Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function customerStore(Request $request)
    {
        $validated = $request->validate([
            'carrier_id' => 'required|exists:carriers,id',
            'origin_id' => 'required|exists:locations,id|different:destination_id',
            'destination_id' => 'required|exists:locations,id',
            'cargo_type' => 'required|string|max:100',
            'total_weight_kg' => 'required|numeric|min:0.1',
            'payment_method' => 'nullable|in:VA_BCA,VA_MANDIRI,QRIS,CREDIT_CARD,LETTER_OF_CREDIT,COD_PORT',
            'special_instructions' => 'nullable|string|max:1000',
        ]);

        $validated['customer_id'] = auth()->id();
        $validated['expected_departure'] = now()->addDay();
        $validated['expected_arrival'] = now()->addDays(10);
        $validated['shipping_cost'] = max(5000000, round($validated['total_weight_kg'] * 2200));
        $validated['payment_status'] = 'UNPAID';
        $validated['current_status'] = 'BOOKED';

        try {
            $shipment = $this->shipmentService->createShipment($validated, auth()->user());
            return redirect()->route('shipments.show', $shipment->id)
                ->with('success', "Pesanan pengiriman #{$shipment->shipment_number} berhasil dibuat.");
        } catch (Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(int $id)
    {
        $shipment = Shipment::with([
            'customer',
            'carrier',
            'origin',
            'destination',
            'currentLocation',
            'items',
            'trackingEvents.location',
            'trackingEvents.creator',
            'exceptions.reporter',
            'exceptions.resolver',
        ])->findOrFail($id);

        $user = auth()->user();
        if ($user->isCustomer() && $shipment->customer_id !== $user->id) {
            abort(403, 'Unauthorized: You can only view your own shipments.');
        }

        // Fetch live weather data for destination or current location (Slide 9)
        $targetLat = $shipment->destination->latitude;
        $targetLon = $shipment->destination->longitude;
        $weatherData = $this->externalApiService->getWeather($targetLat, $targetLon);

        $locations = Location::all();

        return view('shipments.show', compact('shipment', 'weatherData', 'locations'));
    }

    public function edit(int $id)
    {
        $this->authorizeAction();

        $shipment = Shipment::with('items')->findOrFail($id);
        $carriers = Carrier::where('status', 'ACTIVE')->get();
        $locations = Location::all();

        return view('shipments.edit', compact('shipment', 'carriers', 'locations'));
    }

    public function update(ShipmentUpdateRequest $request, int $id)
    {
        $this->authorizeAction();

        $shipment = Shipment::findOrFail($id);
        $validated = $request->validated();

        try {
            if (isset($validated['current_status']) && $validated['current_status'] !== $shipment->current_status) {
                $this->shipmentService->updateStatus($shipment, $validated['current_status'], auth()->user());
            }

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

            return redirect()->route('shipments.show', $shipment->id)
                ->with('success', 'Shipment updated successfully.');
        } catch (Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function destroy(int $id)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Forbidden: Only administrators can delete shipments.');
        }

        $shipment = Shipment::findOrFail($id);
        $num = $shipment->shipment_number;
        $shipment->delete();

        return redirect()->route('shipments.index')
            ->with('success', "Shipment #{$num} deleted successfully.");
    }

    protected function authorizeAction()
    {
        $user = auth()->user();
        if (!$user->isAdmin() && !$user->isOperator()) {
            abort(403, 'Forbidden: Only logistics operators and administrators can perform this action.');
        }
    }
}
