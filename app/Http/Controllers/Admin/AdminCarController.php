<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Car;

class AdminCarController extends Controller
{
    public function index()
    {
        $cars = Car::latest()->paginate(10);
        return view('admin.cars.index', compact('cars'));
    }

    public function create()
    {
        return view('admin.cars.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'fuel_type' => 'nullable|string|max:100',
            'seating' => 'required|integer|min:2',
            'price' => 'nullable|numeric|min:0',
            'rate_per_km' => 'required|numeric|min:0',
            'driver_allowance' => 'required|numeric|min:0',
            'min_kms' => 'required|integer|min:0',
            'image' => 'nullable|string|url',
            'is_ac' => 'sometimes|boolean',
            'is_active' => 'sometimes|boolean'
        ]);

        $data['is_ac'] = $request->has('is_ac');
        $data['is_active'] = $request->has('is_active');

        Car::create($data);
        return redirect()->route('admin.cars.index')->with('success', 'New vehicle onboarded successfully.');
    }

    public function edit(Car $car)
    {
        return view('admin.cars.edit', compact('car'));
    }

    public function update(Request $request, Car $car)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'fuel_type' => 'nullable|string|max:100',
            'seating' => 'required|integer|min:2',
            'price' => 'nullable|numeric|min:0',
            'rate_per_km' => 'required|numeric|min:0',
            'driver_allowance' => 'required|numeric|min:0',
            'min_kms' => 'required|integer|min:0',
            'image' => 'nullable|string|url',
            'is_ac' => 'sometimes|boolean',
            'is_active' => 'sometimes|boolean'
        ]);

        $data['is_ac'] = $request->has('is_ac');
        $data['is_active'] = $request->has('is_active');

        $car->update($data);
        return redirect()->route('admin.cars.index')->with('success', 'Vehicle specifications updated successfully.');
    }

    public function destroy(Car $car)
    {
        $car->delete();
        return redirect()->route('admin.cars.index')->with('success', 'Car deleted successfully.');
    }
}
