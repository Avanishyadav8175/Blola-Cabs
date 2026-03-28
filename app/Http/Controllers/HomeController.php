<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    public function index()
    {
        $categories = [
            '5 Seater' => Car::where('type', '5 Seater')->first(),
            '7 Seater' => Car::where('type', '7 Seater')->first(),
        ];
        
        return view('home', compact('categories'));
    }

    public function cars(Request $request)
    {
        $request->validate([
            'pickup' => 'nullable|string',
            'drop' => 'nullable|string',
            'seating' => 'nullable|integer'
        ]);

        $query = Car::query();
        
        if ($request->has('seating') && $request->seating) {
            $query->where('seating', $request->seating);
        }

        $cars = $query->get();

        $calculation = [
            'distance' => null,
            'pickup' => $request->pickup,
            'drop' => $request->drop,
        ];

        if ($request->pickup && $request->drop) {
            $calculation['distance'] = $this->calculateDistance($request->pickup, $request->drop);
        }

        return view('cars.index', compact('cars', 'calculation'));
    }

    private function calculateDistance($origin, $destination)
    {
        $apiKey = Setting::where('key', 'google_maps_api_key')->value('value');
        if (!$apiKey) return null;

        try {
            $response = Http::get("https://maps.googleapis.com/maps/api/distancematrix/json", [
                'origins' => $origin,
                'destinations' => $destination,
                'key' => $apiKey
            ]);

            if ($response->successful() && isset($response->json()['rows'][0]['elements'][0]['distance'])) {
                $meters = $response->json()['rows'][0]['elements'][0]['distance']['value'];
                return round($meters / 1000, 2); // In km
            }
        } catch (\Exception $e) {
            return null;
        }

        return null;
    }

    public function show(Car $car)
    {
        return view('cars.show', compact('car'));
    }
}
