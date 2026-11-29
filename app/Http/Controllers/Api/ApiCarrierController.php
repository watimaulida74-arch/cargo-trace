<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiCarrierController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => Carrier::all(),
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Forbidden: Only admin can manage carriers'], 403);
        }

        $validated = $request->validate([
            'code' => 'required|string|max:10|unique:carriers',
            'name' => 'required|string|max:255',
            'service_type' => 'required|in:SEA_FREIGHT,AIR_FREIGHT,ROAD_TRANSPORT,MULTIMODAL',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string',
            'tracking_portal_url' => 'nullable|url',
        ]);

        $carrier = Carrier::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Carrier created successfully',
            'data' => $carrier,
        ], 201);
    }
}
