<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class ExternalApiService
{
    protected string $weatherUrl;
    protected string $geocodingUrl;
    protected int $timeout;

    public function __construct()
    {
        $this->weatherUrl = env('WEATHER_API_URL', 'https://api.open-meteo.com/v1/forecast');
        $this->geocodingUrl = env('GEOCODING_API_URL', 'https://nominatim.openstreetmap.org/search');
        $this->timeout = (int) env('EXTERNAL_API_TIMEOUT', 5);
    }

    /**
     * Fetch real-time maritime/port weather for given coordinates.
     * Slide 9: "Tangani timeout, error response, dan data kosong."
     */
    public function getWeather(float $latitude, float $longitude): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->retry(2, 200)
                ->get($this->weatherUrl, [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'current' => 'temperature_2m,relative_humidity_2m,wind_speed_10m,weather_code',
                    'timezone' => 'auto',
                ]);

            if ($response->successful()) {
                $data = $response->json();
                $current = $data['current'] ?? [];

                return [
                    'success' => true,
                    'temperature_celsius' => $current['temperature_2m'] ?? null,
                    'wind_speed_kmh' => $current['wind_speed_10m'] ?? null,
                    'humidity_pct' => $current['relative_humidity_2m'] ?? null,
                    'weather_code' => $current['weather_code'] ?? 0,
                    'condition_label' => $this->mapWeatherCode($current['weather_code'] ?? 0),
                    'source' => 'Open-Meteo Maritime Weather API',
                ];
            }
        } catch (Throwable $e) {
            Log::warning("Weather API request failed: " . $e->getMessage());
        }

        // Graceful fallback for offline / mock testing
        return [
            'success' => false,
            'temperature_celsius' => 28.5,
            'wind_speed_kmh' => 14.2,
            'humidity_pct' => 78,
            'weather_code' => 1,
            'condition_label' => 'Mainly Clear (Cached/Offline Simulation)',
            'source' => 'Fallback Simulator',
        ];
    }

    /**
     * Geocode query into geographic coordinates using OpenStreetMap Nominatim.
     */
    public function geocode(string $query): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->withHeaders([
                    'User-Agent' => 'CargoTrace-Logistics-Platform/1.0',
                ])
                ->get($this->geocodingUrl, [
                    'q' => $query,
                    'format' => 'json',
                    'limit' => 1,
                ]);

            if ($response->successful() && !empty($response->json())) {
                $first = $response->json()[0];
                return [
                    'success' => true,
                    'name' => $first['display_name'] ?? $query,
                    'latitude' => (float) $first['lat'],
                    'longitude' => (float) $first['lon'],
                    'source' => 'OpenStreetMap Nominatim',
                ];
            }
        } catch (Throwable $e) {
            Log::warning("Geocoding API request failed: " . $e->getMessage());
        }

        return [
            'success' => false,
            'name' => $query,
            'latitude' => 0.0,
            'longitude' => 0.0,
            'source' => 'Fallback (Default Port Location)',
        ];
    }

    /**
     * Interpret WMO weather codes.
     */
    protected function mapWeatherCode(int $code): string
    {
        return match ($code) {
            0 => 'Clear Sky',
            1, 2, 3 => 'Mainly Clear / Partly Cloudy',
            45, 48 => 'Foggy / Reduced Visibility',
            51, 53, 55 => 'Drizzle',
            61, 63, 65 => 'Rain Swells',
            80, 81, 82 => 'Violent Rain Showers',
            95, 96, 99 => 'Severe Marine Thunderstorm',
            default => 'Moderate Maritime Conditions',
        };
    }
}
