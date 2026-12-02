<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class BmkgWeatherService
{
    public function fromCoordinates(float $latitude, float $longitude): array
    {
        $cacheKey = 'bmkg.weather.coordinates.'.md5(round($latitude, 3).':'.round($longitude, 3));

        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($latitude, $longitude): array {
            try {
                $reverse = Http::withHeaders([
                    'User-Agent' => 'Tagaroa/1.0 (portal pers mahasiswa)',
                    'Accept-Language' => 'id',
                ])->connectTimeout(3)->timeout(6)->get('https://nominatim.openstreetmap.org/reverse', [
                    'lat' => $latitude,
                    'lon' => $longitude,
                    'format' => 'jsonv2',
                    'zoom' => 18,
                    'addressdetails' => 1,
                ]);

                if (! $reverse->successful()) {
                    return [];
                }

                $address = $reverse->json('address', []);
                $queries = collect([
                    $address['village'] ?? null,
                    $address['hamlet'] ?? null,
                    $address['suburb'] ?? null,
                    $address['town'] ?? null,
                    $address['city'] ?? null,
                    $address['municipality'] ?? null,
                ])->filter()->unique()->values();
                $adm4 = null;
                $placeName = $queries->first() ?: 'Lokasi Anda';

                foreach ($queries as $query) {
                    $regions = Http::acceptJson()->connectTimeout(3)->timeout(6)->get('https://bmkg-api.dhanypedia.com/v1/wilayah/search', ['q' => $query]);
                    $results = $regions->json('data', []);
                    $results = $results['results'] ?? $results;
                    $match = collect(is_array($results) ? $results : [])->first(fn ($region) => is_array($region) && ! empty($region['adm4']));

                    if ($match) {
                        $adm4 = $match['adm4'];
                        $placeName = $match['desa'] ?? $match['kecamatan'] ?? $placeName;
                        break;
                    }
                }

                if (! $adm4) {
                    return [];
                }

                $forecast = Http::acceptJson()->connectTimeout(3)->timeout(6)->retry(1, 150)->get('https://api.bmkg.go.id/publik/prakiraan-cuaca', ['adm4' => $adm4]);

                if (! $forecast->successful()) {
                    return [];
                }

                $location = $forecast->json('lokasi', []);
                $city = $location['kotkab'] ?? $address['city'] ?? $placeName;
                $city = preg_replace('/^(Kabupaten|Kab\.?|Kota Administrasi|Kota)\s+/i', '', $city) ?: $city;

                return $this->formatForecast($forecast->json(), $city, $placeName);
            } catch (Throwable) {
                return [];
            }
        });
    }

    private function formatForecast(array $payload, string $city, string $placeName): array
    {
        $days = $payload['data'][0]['cuaca'] ?? [];
        $today = now('Asia/Makassar')->toDateString();
        $forecasts = collect($days)->flatten(1)->filter(fn ($item) => is_array($item) && str_starts_with((string) ($item['local_datetime'] ?? ''), $today))->values();
        $forecasts = $forecasts->isEmpty() ? collect($days[0] ?? [])->filter('is_array')->values() : $forecasts;

        if ($forecasts->isEmpty()) {
            return [];
        }

        $temperatures = $forecasts->pluck('t')->filter(fn ($temperature) => is_numeric($temperature))->map(fn ($temperature) => (int) $temperature);
        $morning = $forecasts->first(fn (array $forecast): bool => str_ends_with((string) ($forecast['local_datetime'] ?? ''), '08:00:00')) ?: $forecasts->first();
        $time = Carbon::parse($morning['local_datetime'] ?? now('Asia/Makassar'))->timezone('Asia/Makassar');

        return [
            'city' => $city,
            'place' => $placeName,
            'min' => $temperatures->min(),
            'max' => $temperatures->max(),
            'condition' => $morning['weather_desc'] ?? 'Berawan',
            'time' => $time->format('H.i'),
            'source_url' => 'https://data.bmkg.go.id/prakiraan-cuaca/',
        ];
    }
}
