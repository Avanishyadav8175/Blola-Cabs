@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-12 px-4 sm:px-6">
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-700 to-indigo-900 px-8 py-6 text-white flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-extrabold tracking-tight mb-1">Confirm Registration</h2>
                <p class="text-blue-200">Book your {{ $car->name }} instantly</p>
            </div>
            <i class="fas fa-calendar-check text-4xl text-blue-300 opacity-50"></i>
        </div>

        <form action="{{ route('booking.store', $car->id) }}" method="POST" class="p-8">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <!-- Vehicle Outline -->
                <div class="md:col-span-2 flex items-center gap-6 p-4 bg-gray-50 rounded-xl border border-gray-200">
                    <div class="w-32 h-20 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                        @if($car->image)
                            <img src="{{ $car->image }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div>
                        <h4 class="text-xl font-bold text-gray-900">{{ $car->name }}</h4>
                        <div class="flex gap-4 mt-2 text-sm text-gray-600 font-semibold">
                            <span><i class="fas fa-users text-blue-500 mr-1"></i> {{ $car->seating }} Seats</span>
                            <span><i class="fas fa-tag text-green-500 mr-1"></i> {{ $car->type }}</span>
                        </div>
                    </div>
                </div>

                <!-- Personal Info -->
                <div class="space-y-6">
                    <h3 class="text-lg font-bold border-b pb-2 text-gray-800">Passenger Details</h3>
                    
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Full Name</label>
                        <input type="text" name="customer_name" required class="w-full border-gray-300 border px-4 py-3 rounded-xl focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Phone Number</label>
                        <input type="tel" name="customer_phone" required class="w-full border-gray-300 border px-4 py-3 rounded-xl focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <!-- Trip Details -->
                <div class="space-y-6">
                    <h3 class="text-lg font-bold border-b pb-2 text-gray-800">Trip Details</h3>
                    
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Pickup Location</label>
                        <input type="text" name="pickup_location" value="{{ $pickup ?? 'Saharanpur' }}" readonly class="w-full border-gray-200 bg-gray-50 border px-4 py-3 rounded-xl focus:ring-blue-500 focus:border-blue-500 cursor-not-allowed">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Drop Location (Pan India)</label>
                        <input type="text" id="drop_location" name="drop_location" value="{{ $drop }}" required class="w-full border-gray-300 border px-4 py-3 rounded-xl focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Date & Time</label>
                        <input type="datetime-local" name="booking_datetime" value="{{ request('datetime') }}" required class="w-full border-gray-300 border px-4 py-3 rounded-xl focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <input type="hidden" name="distance" value="{{ $distance }}">
                </div>

                <!-- Fare Summary -->
                <div class="md:col-span-2">
                    <div class="bg-blue-50 rounded-2xl p-6 border border-blue-100">
                        <h3 class="text-lg font-bold text-blue-900 mb-4 flex items-center gap-2">
                            <i class="fas fa-file-invoice-dollar"></i> Fare Summary
                        </h3>
                        
                        <div class="space-y-3">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Route Distance</span>
                                <span class="font-bold text-gray-900">{{ number_format($distance, 2) }} KM</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Vehicle Rate ({{ $car->name }})</span>
                                <span class="font-bold text-gray-900">₹{{ number_format($car->rate_per_km, 2) }} / KM</span>
                            </div>
                            <div class="h-px bg-blue-100 my-2"></div>
                            <div class="flex justify-between items-center pt-2">
                                <span class="text-lg font-bold text-blue-900">Estimated Total Fare</span>
                                <div class="text-right">
                                    <span class="text-3xl font-black text-blue-600">₹{{ number_format(max($car->rate_per_km * $distance, $car->price ?? 1750), 0) }}</span>
                                    <p class="text-[10px] text-gray-400 mt-1 uppercase font-black tracking-widest">Excludes Tolls & Taxes</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 p-4 bg-white/50 rounded-xl border border-blue-100 flex items-center gap-3">
                            <input type="checkbox" name="is_ac" id="is_ac" value="1" checked class="w-5 h-5 text-blue-600 rounded">
                            <label for="is_ac" class="font-bold text-gray-800 cursor-pointer">I need Air Conditioning (AC) in my ride</label>
                        </div>
                    </div>
                </div>

                @if(isset($site_settings['google_maps_api_key']) && $site_settings['google_maps_api_key'] != '')
                <script src="https://maps.googleapis.com/maps/api/js?key={{ $site_settings['google_maps_api_key'] }}&libraries=places"></script>
                <script>
                    function initAutocomplete() {
                        var input = document.getElementById('drop_location');
                        var options = {
                            componentRestrictions: {country: "in"},
                            fields: ["address_components", "geometry", "name"],
                        };
                        new google.maps.places.Autocomplete(input, options);
                    }
                    google.maps.event.addDomListener(window, 'load', initAutocomplete);
                </script>
                @endif
            </div>

            <div class="pt-6 border-t border-gray-200 mt-6 pt-6">
                <!-- Errors -->
                @if ($errors->any())
                    <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6 font-semibold">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-extrabold py-4 px-6 rounded-xl shadow-lg transition shadow-blue-500/30 text-xl flex items-center justify-center gap-3">
                    <i class="fas fa-shield-alt"></i> Proceed to Checkout
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
