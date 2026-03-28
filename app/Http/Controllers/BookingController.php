<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\Booking;

class BookingController extends Controller
{
    public function create(Car $car, Request $request)
    {
        $pickup = $request->query('pickup', 'Saharanpur');
        $drop = $request->query('drop', '');
        $distance = $request->query('distance', 0);
        
        return view('booking.create', compact('car', 'pickup', 'drop', 'distance'));
    }

    public function store(Request $request, Car $car)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'pickup_location' => 'required|string|max:255',
            'drop_location' => 'required|string|max:255',
            'booking_datetime' => 'required|date|after_or_equal:today',
            'distance' => 'nullable|numeric',
        ]);

        $distance = (float)($request->distance ?? 0);
        $ratePerKm = (float)($car->rate_per_km ?? 10);
        $minKms = (int)($car->min_kms ?? 250);
        $driverAllowance = (float)($car->driver_allowance ?? 300);

        // Advanced Logic: Max of actual distance OR minimum billable KM
        $billableDistance = max($distance, $minKms);
        
        // Total = (Distance * Rate) + Allowance
        $totalPrice = ($billableDistance * $ratePerKm) + $driverAllowance;
        
        // Final fallback: Ensure it doesn't drop below the base price placeholder if set
        if ($car->price && $totalPrice < $car->price) {
            $totalPrice = $car->price;
        }

        $booking = new Booking();
        $booking->car_id = $car->id;
        $booking->customer_name = $request->customer_name;
        $booking->customer_phone = $request->customer_phone;
        $booking->pickup_location = $request->pickup_location;
        $booking->drop_location = $request->drop_location;
        $booking->distance = $distance; // Store actual distance for analytics
        $booking->booking_datetime = $request->booking_datetime;
        $booking->is_ac = $car->is_ac; // Set from car specs
        $booking->total_price = $totalPrice; 
        $booking->status = 'pending';
        $booking->save();

        return redirect()->route('booking.summary', $booking->id)->with('success', 'Your ride has been scheduled with advanced pricing!');
    }

    public function summary(Booking $booking)
    {
        $booking->load('car');
        return view('booking.summary', compact('booking'));
    }
}
