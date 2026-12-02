<?php

namespace App\Http\Controllers;

use App\Services\BmkgWeatherService;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    public function local(Request $request, BmkgWeatherService $weather): \Illuminate\Http\JsonResponse
    {
        $coordinates = $request->validate([
            'lat' => ['required', 'numeric', 'between:-11,6'],
            'lon' => ['required', 'numeric', 'between:95,141'],
        ]);

        return response()->json($weather->fromCoordinates((float) $coordinates['lat'], (float) $coordinates['lon']));
    }
}
