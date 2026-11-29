<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExceptionStoreRequest;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class ApiExceptionController extends Controller
{
    protected ExceptionService $exceptionService;

    public function __construct(ExceptionService $exceptionService)
    {
        $this->exceptionService = $exceptionService;
    }

    public function index(Request $request, int $shipmentId): JsonResponse
    {
        $shipment = Shipment::find($shipmentId);
        if (!$shipment) {
            return response()->json(['success' => false, 'message' => 'Shipment not found'], 404);
        }

        $user = $request->user();
        if ($user->isCustomer() && $shipment->customer_id !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
        }

        $exceptions = $shipment->exceptions()->with(['reporter:id,name', 'resolver:id,name'])->get();

        return response()->json([
            'success' => true,
            'data' => $exceptions,
        ], 200);
    }

    public function store(ExceptionStoreRequest $request, int $shipmentId): JsonResponse
    {
        $shipment = Shipment::find($shipmentId);
        if (!$shipment) {
            return response()->json(['success' => false, 'message' => 'Shipment not found'], 404);
        }

        try {
            $exception = $this->exceptionService->raiseException($shipment, $request->validated(), $request->user());

            return response()->json([
                'success' => true,
                'message' => 'Shipment exception reported successfully',
                'data' => $exception->load('reporter:id,name'),
            ], 201);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        if ($user->isCustomer()) {
            return response()->json(['success' => false, 'message' => 'Forbidden: Customers cannot update exception statuses'], 403);
        }

        $exception = ShipmentException::find($id);
        if (!$exception) {
            return response()->json(['success' => false, 'message' => 'Exception not found'], 404);
        }

        $validated = $request->validate([
            'status' => 'sometimes|in:OPEN,INVESTIGATING,RESOLVED',
            'resolution_notes' => 'nullable|string|max:1000',
        ]);

        try {
            $updated = $this->exceptionService->updateException($exception, $validated, $user);

            return response()->json([
                'success' => true,
                'message' => 'Exception updated successfully',
                'data' => $updated->load(['reporter:id,name', 'resolver:id,name']),
            ], 200);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
