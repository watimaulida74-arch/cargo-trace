<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExceptionStoreRequest;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use Illuminate\Http\Request;
use Throwable;

class ShipmentExceptionController extends Controller
{
    protected ExceptionService $exceptionService;

    public function __construct(ExceptionService $exceptionService)
    {
        $this->exceptionService = $exceptionService;
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $query = ShipmentException::with(['shipment.carrier', 'shipment.customer', 'reporter', 'resolver']);

        if ($user->isCustomer()) {
            $query->whereHas('shipment', function ($q) use ($user) {
                $q->where('customer_id', $user->id);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('type')) {
            $query->where('exception_type', $request->type);
        }
        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        $exceptions = $query->latest('detected_at')->paginate(12)->withQueryString();

        return view('exceptions.index', compact('exceptions'));
    }

    public function store(ExceptionStoreRequest $request, int $shipmentId)
    {
        $shipment = Shipment::findOrFail($shipmentId);

        try {
            $this->exceptionService->raiseException($shipment, $request->validated(), auth()->user());
            return redirect()->route('shipments.show', $shipment->id)
                ->with('success', 'Incident exception flagged and logged.');
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function update(Request $request, int $id)
    {
        $user = auth()->user();
        if ($user->isCustomer()) {
            abort(403, 'Forbidden');
        }

        $exception = ShipmentException::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:OPEN,INVESTIGATING,RESOLVED',
            'resolution_notes' => 'nullable|string|max:1000',
        ]);

        try {
            $this->exceptionService->updateException($exception, $validated, $user);
            return back()->with('success', 'Exception status updated successfully.');
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
