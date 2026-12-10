<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class DeliveryFeeService
{
    /**
     * Geocode a Sri Lankan address, raw coordinates, or Google Maps URL into lat/lng.
     *
     * @return array{lat: float, lng: float, display_name: string, google_maps_url: string}|null
     */
    public function geocodeAddress(string $query): ?array
    {
        $query = trim($query);
        if ($query === '') {
            return null;
        }

        // 1. Check if the input is a Google Maps link or raw coordinates
        if ($coords = $this->extractCoordinatesFromTextOrUrl($query)) {
            $displayName = $this->reverseGeocode($coords['lat'], $coords['lng'])
                ?? sprintf('%.5f, %.5f', $coords['lat'], $coords['lng']);

            return [
                'lat' => $coords['lat'],
                'lng' => $coords['lng'],
                'display_name' => $displayName,
                'google_maps_url' => $this->googleMapsUrl($coords['lat'], $coords['lng']),
            ];
        }

        // 2. Query OpenStreetMap Nominatim restricted to Sri Lanka
        try {
            $response = $this->httpClient(5)
                ->withHeaders([
                    'User-Agent' => 'ChristiTradeCenter/1.0 (https://christitradecenter.lk)',
                    'Accept-Language' => 'en',
                ])
                ->get('https://nominatim.openstreetmap.org/search', [
                    'q' => $query,
                    'countrycodes' => 'lk',
                    'format' => 'jsonv2',
                    'limit' => 1,
                ]);

            if ($response->successful()) {
                $results = $response->json();
                if (is_array($results) && ! empty($results[0]['lat']) && ! empty($results[0]['lon'])) {
                    $lat = (float) $results[0]['lat'];
                    $lng = (float) $results[0]['lon'];

                    return [
                        'lat' => $lat,
                        'lng' => $lng,
                        'display_name' => (string) ($results[0]['display_name'] ?? $query),
                        'google_maps_url' => $this->googleMapsUrl($lat, $lng),
                    ];
                }
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return null;
    }

    /**
     * Reverse-geocode coordinates into a readable address via Nominatim.
     */
    public function reverseGeocode(float $lat, float $lng): ?string
    {
        try {
            $response = $this->httpClient(4)
                ->withHeaders([
                    'User-Agent' => 'ChristiTradeCenter/1.0 (https://christitradecenter.lk)',
                    'Accept-Language' => 'en',
                ])
                ->get('https://nominatim.openstreetmap.org/reverse', [
                    'lat' => $lat,
                    'lon' => $lng,
                    'format' => 'jsonv2',
                ]);

            if ($response->successful()) {
                $data = $response->json();
                if (! empty($data['display_name'])) {
                    return (string) $data['display_name'];
                }
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return null;
    }

    /**
     * Calculate road distance (km) and delivery fee (LKR) from the shop to the given coordinates.
     *
     * @return array{distance_km: float, delivery_fee: float, source: string, google_maps_url: string}
     */
    public function calculateFromCoordinates(float $lat, float $lng): array
    {
        $shopLat = (float) config('delivery.shop_lat', 7.37112);
        $shopLng = (float) config('delivery.shop_lng', 79.83184);

        $distanceKm = null;
        $source = 'haversine';

        // Try OSRM driving route distance first
        try {
            $url = sprintf(
                'https://router.project-osrm.org/route/v1/driving/%.6F,%.6F;%.6F,%.6F',
                $shopLng,
                $shopLat,
                $lng,
                $lat
            );

            $response = $this->httpClient(4)->get($url, ['overview' => 'false']);
            if ($response->successful()) {
                $meters = data_get($response->json(), 'routes.0.distance');
                if (is_numeric($meters) && $meters >= 0) {
                    $distanceKm = round(((float) $meters) / 1000, 2);
                    $source = 'osrm';
                }
            }
        } catch (\Throwable $e) {
            report($e);
        }

        // Fallback to Haversine * 1.25 road winding factor
        if ($distanceKm === null) {
            $straightKm = $this->haversineKm($shopLat, $shopLng, $lat, $lng);
            $distanceKm = round($straightKm * 1.25, 2);
        }

        return [
            'distance_km' => $distanceKm,
            'delivery_fee' => $this->feeForDistance($distanceKm),
            'source' => $source,
            'google_maps_url' => $this->googleMapsUrl($lat, $lng),
        ];
    }

    /**
     * Compute tiered LKR delivery fee from distance in kilometers.
     */
    public function feeForDistance(float $distanceKm): float
    {
        $baseFee = (float) config('delivery.base_fee', 200);
        $baseKm = (float) config('delivery.base_distance_km', 3);
        $midLimitKm = (float) config('delivery.mid_tier_limit_km', 15);
        $midPerKm = (float) config('delivery.mid_tier_per_km', 40);
        $longPerKm = (float) config('delivery.long_tier_per_km', 30);
        $minFee = (float) config('delivery.min_fee', 200);
        $maxFee = (float) config('delivery.max_fee', 2500);

        if ($distanceKm <= $baseKm) {
            $fee = $baseFee;
        } elseif ($distanceKm <= $midLimitKm) {
            $fee = $baseFee + (($distanceKm - $baseKm) * $midPerKm);
        } else {
            $midSpanFee = ($midLimitKm - $baseKm) * $midPerKm;
            $fee = $baseFee + $midSpanFee + (($distanceKm - $midLimitKm) * $longPerKm);
        }

        $rounded = ceil($fee / 10) * 10;

        return (float) max($minFee, min($maxFee, $rounded));
    }

    public function googleMapsUrl(float $lat, float $lng): string
    {
        return sprintf('https://www.google.com/maps?q=%.6F,%.6F', $lat, $lng);
    }

    /**
     * Extract lat/lng from raw "lat, lng" text or Google Maps URLs (including shortened links).
     *
     * @return array{lat: float, lng: float}|null
     */
    public function extractCoordinatesFromTextOrUrl(string $input): ?array
    {
        $text = trim($input);

        // Follow redirects if it's a shortened Google Maps link
        if (preg_match('#https?://(maps\.app\.goo\.gl|goo\.gl/maps)/\S+#i', $text, $urlMatch)) {
            try {
                $response = $this->httpClient(5)
                    ->withOptions(['allow_redirects' => ['track_redirects' => true]])
                    ->get($urlMatch[0]);
                $history = $response->header('X-Guzzle-Redirect-History');
                if (is_string($history) && $history !== '') {
                    $text .= ' ' . $history;
                }
                $effectiveUri = (string) $response->effectiveUri();
                if ($effectiveUri !== '') {
                    $text .= ' ' . $effectiveUri;
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }

        // Match @lat,lng or ?q=lat,lng or !3dlat!4dlng or raw lat, lng
        $patterns = [
            '/@(-?\d{1,2}\.\d+),\s*(-?\d{1,3}\.\d+)/',
            '/[?&](?:q|ll)=(-?\d{1,2}\.\d+),\s*(-?\d{1,3}\.\d+)/',
            '/!3d(-?\d{1,2}\.\d+)!4d(-?\d{1,3}\.\d+)/',
            '/^\s*(-?\d{1,2}\.\d+)\s*,\s*(-?\d{1,3}\.\d+)\s*$/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text, $m)) {
                $lat = (float) $m[1];
                $lng = (float) $m[2];
                if ($lat >= -90 && $lat <= 90 && $lng >= -180 && $lng <= 180) {
                    return ['lat' => $lat, 'lng' => $lng];
                }
            }
        }

        return null;
    }

    private function httpClient(int $timeoutSeconds)
    {
        $client = Http::timeout($timeoutSeconds);

        if (app()->environment('local')) {
            $client = $client->withoutVerifying();
        }

        return $client;
    }

    private function haversineKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return 2 * $earthRadius * asin(min(1.0, sqrt($a)));
    }
}
