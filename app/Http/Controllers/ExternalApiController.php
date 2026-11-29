<?php

namespace App\Http\Controllers;

use App\Services\ExternalApiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExternalApiController extends Controller
{
    protected ExternalApiService $externalApiService;

    public function __construct(ExternalApiService $externalApiService)
    {
        $this->externalApiService = $externalApiService;
    }

    public function weather(Request $request): JsonResponse
    {
        $lat = (float) $request->get('latitude', 0.0);
        $lon = (float) $request->get('longitude', 0.0);

        $weather = $this->externalApiService->getWeather($lat, $lon);

        return response()->json($weather);
    }

    public function geocode(Request $request): JsonResponse
    {
        $query = (string) $request->get('query', '');
        if (empty($query)) {
            return response()->json(['success' => false, 'message' => 'Query parameter required'], 400);
        }

        $geo = $this->externalApiService->geocode($query);

        return response()->json($geo);
    }
}
