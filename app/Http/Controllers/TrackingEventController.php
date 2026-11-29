<?php

namespace App\Http\Controllers;

use App\Http\Requests\TrackingEventStoreRequest;
use App\Models\Shipment;
use App\Services\TrackingService;
use Illuminate\Http\Request;
use Throwable;

class TrackingEventController extends Controller
{
    protected TrackingService $trackingService;

    public function __construct(TrackingService $trackingService)
    {
        $this->trackingService = $trackingService;
    }

    public function store(TrackingEventStoreRequest $request, int $shipmentId)
    {
        $shipment = Shipment::findOrFail($shipmentId);

        try {
            $this->trackingService->addEvent($shipment, $request->validated(), auth()->user());
            return redirect()->route('shipments.show', $shipment->id)
                ->with('success', 'Tracking checkpoint recorded successfully.');
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function map(int $shipmentId)
    {
        $shipment = Shipment::with(['origin', 'destination', 'currentLocation', 'trackingEvents.location'])
            ->findOrFail($shipmentId);

        $user = auth()->user();
        if ($user->isCustomer() && $shipment->customer_id !== $user->id) {
            abort(403, 'Forbidden');
        }

        return view('tracking.map', compact('shipment'));
    }
}
