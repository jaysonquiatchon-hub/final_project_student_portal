<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PsgcController extends Controller
{
    /**
     * Get all Philippine provinces.
     */
    public function provinces(): JsonResponse
    {
        return $this->fetchLocations('provinces');
    }

    /**
     * Get cities and municipalities under a province.
     */
    public function cities(string $provinceCode): JsonResponse
    {
        if (!ctype_digit($provinceCode)) {
            return response()->json([
                'message' => 'Invalid province code.',
            ], 422);
        }

        $endpoint = 'provinces/' . rawurlencode($provinceCode)
            . '/cities-municipalities';

        return $this->fetchLocations($endpoint);
    }

    /**
     * Get barangays under a city or municipality.
     */
    public function barangays(string $cityCode): JsonResponse
    {
        if (!ctype_digit($cityCode)) {
            return response()->json([
                'message' => 'Invalid city or municipality code.',
            ], 422);
        }

        $endpoint = 'cities-municipalities/' . rawurlencode($cityCode)
            . '/barangays';

        return $this->fetchLocations($endpoint);
    }

    /**
     * Send a request to the PSGC API and handle its response.
     */
    private function fetchLocations(string $endpoint): JsonResponse
    {
        try {
            $response = Http::baseUrl(
                rtrim(config('services.psgc.base_url'), '/') . '/'
            )
                ->acceptJson()
                ->timeout(config('services.psgc.timeout', 10))
                ->get($endpoint);

        } catch (ConnectionException $exception) {
            Log::warning('PSGC API connection failed.', [
                'endpoint' => $endpoint,
            ]);

            return response()->json([
                'message' => 'The location service is temporarily unavailable. Please try again.',
            ], 503);
        }

        if ($response->status() === 404) {
            return response()->json([
                'message' => 'The requested location was not found.',
            ], 404);
        }

        if (!$response->successful()) {
            Log::warning('PSGC API returned an unsuccessful response.', [
                'endpoint' => $endpoint,
                'status' => $response->status(),
            ]);

            return response()->json([
                'message' => 'Unable to retrieve location data. Please try again later.',
            ], 503);
        }

        $payload = $response->json();

        // Support both direct lists and data-wrapped responses.
        if (isset($payload['data']) && is_array($payload['data'])) {
            $payload = $payload['data'];
        }

        if (!is_array($payload)) {
            return response()->json([
                'message' => 'Invalid response received from the location service.',
            ], 502);
        }

        $locations = collect($payload)
            ->filter(function ($item) {
                return is_array($item)
                    && isset($item['code'], $item['name']);
            })
            ->map(function ($item) {
                $name = (string) $item['name'];

                // Correct double-encoded ñ characters from the PSGC API.
                $name = str_replace(
                    "\u{00C3}\u{00B1}",
                    "\u{00F1}",
                    $name
                );

                return [
                    'code' => (string) $item['code'],
                    'name' => $name,
                ];
            })
            ->values();

        return response()->json($locations);
    }
}