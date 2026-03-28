@extends('admin.layouts.app')
@section('title', isset($car) ? 'Edit Car: ' . $car->name : 'Add New Car')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('admin.cars.index') }}" class="w-10 h-10 bg-white shadow-sm flex items-center justify-center rounded-xl text-gray-500 hover:text-blue-600 transition">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h2 class="text-2xl font-bold text-gray-800">{{ isset($car) ? 'Edit Fleet Vehicle' : 'Register New Vehicle' }}</h2>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <form action="{{ isset($car) ? route('admin.cars.update', $car->id) : route('admin.cars.store') }}" method="POST" class="space-y-6">
            @csrf
            @if(isset($car)) @method('PUT') @endif
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Car Name / Model</label>
                    <input type="text" name="name" value="{{ old('name', $car->name ?? '') }}" class="w-full border-gray-200 border px-4 py-3 rounded-xl focus:ring-blue-500 focus:border-blue-500 bg-gray-50 focus:bg-white transition" placeholder="e.g. Innova Crysta" required>
                </div>
                
                <!-- Type -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Category Type</label>
                    <select name="type" class="w-full border-gray-200 border px-4 py-3 rounded-xl focus:ring-blue-500 focus:border-blue-500 bg-gray-50 focus:bg-white transition" required>
                        <option value="5 Seater" {{ old('type', $car->type ?? '') == '5 Seater' ? 'selected' : '' }}>5 Seater</option>
                        <option value="7 Seater" {{ old('type', $car->type ?? '') == '7 Seater' ? 'selected' : '' }}>7+ Seater</option>
                        <option value="Luxury" {{ old('type', $car->type ?? '') == 'Luxury' ? 'selected' : '' }}>Luxury Suite</option>
                    </select>
                </div>
                               <!-- Fuel Type -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Fuel Type</label>
                    <select name="fuel_type" class="w-full border-gray-200 border px-4 py-3 rounded-xl focus:ring-blue-500 focus:border-blue-500 bg-gray-50 focus:bg-white transition">
                        <option value="CNG" {{ old('fuel_type', $car->fuel_type ?? '') == 'CNG' ? 'selected' : '' }}>CNG (Eco-friendly)</option>
                        <option value="Diesel" {{ old('fuel_type', $car->fuel_type ?? '') == 'Diesel' ? 'selected' : '' }}>Diesel (Power)</option>
                        <option value="Petrol" {{ old('fuel_type', $car->fuel_type ?? '') == 'Petrol' ? 'selected' : '' }}>Petrol (Smooth)</option>
                        <option value="Electric" {{ old('fuel_type', $car->fuel_type ?? '') == 'Electric' ? 'selected' : '' }}>Electric (EV)</option>
                    </select>
                </div>

                <!-- Seating Capacity -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Seating Capacity</label>
                    <input type="number" name="seating" min="2" value="{{ old('seating', $car->seating ?? 5) }}" class="w-full border-gray-200 border px-4 py-3 rounded-xl focus:ring-blue-500 focus:border-blue-500 bg-gray-50 focus:bg-white transition" required>
                </div>
                
                <!-- Image URL -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Image URL</label>
                    <input type="url" name="image" value="{{ old('image', $car->image ?? '') }}" class="w-full border-gray-200 border px-4 py-3 rounded-xl focus:ring-blue-500 focus:border-blue-500 bg-gray-50 focus:bg-white transition" placeholder="https://example.com/car.jpg">
                    <p class="text-[10px] text-gray-400 mt-2 font-bold uppercase tracking-widest"><i class="fas fa-info-circle mr-1 text-blue-500"></i> Direct image links work best for faster performance</p>
                </div>

                <!-- Advanced Pricing Section -->
                <div class="md:col-span-2 py-4 px-6 bg-blue-50/50 rounded-2xl border border-blue-100/50">
                    <h4 class="text-xs font-black text-blue-600 uppercase tracking-[0.2em] mb-4 flex items-center gap-2">
                        <i class="fas fa-calculator"></i> Pricing Strategy & Rules
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Rate Per KM</label>
                            <div class="flex">
                                <span class="inline-flex items-center px-4 rounded-l-xl border border-r-0 border-gray-200 bg-white text-gray-400 font-bold text-sm">₹</span>
                                <input type="number" name="rate_per_km" step="0.01" value="{{ old('rate_per_km', $car->rate_per_km ?? 10.00) }}" class="w-full border-gray-200 border px-4 py-2.5 rounded-r-xl focus:ring-blue-500 focus:border-blue-500 bg-white transition font-bold" required>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Driver Allowance (Daily)</label>
                            <div class="flex">
                                <span class="inline-flex items-center px-4 rounded-l-xl border border-r-0 border-gray-200 bg-white text-gray-400 font-bold text-sm">₹</span>
                                <input type="number" name="driver_allowance" value="{{ old('driver_allowance', $car->driver_allowance ?? 300) }}" class="w-full border-gray-200 border px-4 py-2.5 rounded-r-xl focus:ring-blue-500 focus:border-blue-500 bg-white transition font-bold" required>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Min Billable KM (Daily)</label>
                            <div class="flex">
                                <span class="inline-flex items-center px-4 rounded-l-xl border border-r-0 border-gray-200 bg-white text-gray-400 font-bold text-sm">KM</span>
                                <input type="number" name="min_kms" value="{{ old('min_kms', $car->min_kms ?? 250) }}" class="w-full border-gray-200 border px-4 py-2.5 rounded-r-xl focus:ring-blue-500 focus:border-blue-500 bg-white transition font-bold" required placeholder="e.g. 250">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Toggles -->
                <div class="md:col-span-2 flex flex-wrap gap-8 items-center bg-gray-50 p-6 rounded-2xl border border-gray-100">
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <div class="relative">
                            <input type="checkbox" name="is_ac" value="1" {{ old('is_ac', $car->is_ac ?? true) ? 'checked' : '' }} class="sr-only">
                            <div class="w-12 h-6 bg-gray-200 rounded-full transition-colors group-hover:bg-gray-300 peer-checked:bg-blue-600"></div>
                            <div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition-transform"></div>
                        </div>
                        <span class="text-xs font-black text-gray-500 uppercase tracking-widest group-hover:text-blue-600 transition-colors">Air Conditioned</span>
                    </label>

                    <label class="flex items-center gap-3 cursor-pointer group">
                        <div class="relative">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $car->is_active ?? true) ? 'checked' : '' }} class="sr-only">
                            <div class="w-12 h-6 bg-gray-200 rounded-full transition-colors group-hover:bg-gray-300 peer-checked:bg-green-500"></div>
                            <div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition-transform"></div>
                        </div>
                        <span class="text-xs font-black text-gray-500 uppercase tracking-widest group-hover:text-green-600 transition-colors">Visible in Listing</span>
                    </label>
                </div>
            </div>

            <style>
                input:checked ~ .w-12 { background-color: var(--tw-bg-opacity); }
                input:checked ~ .dot { transform: translateX(24px); }
            </style>
            </div>

            <div class="pt-6 border-t border-gray-100 flex justify-end gap-3">
                <a href="{{ route('admin.cars.index') }}" class="px-6 py-3 rounded-xl font-bold bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 transition">Cancel</a>
                <button type="submit" class="px-6 py-3 rounded-xl font-bold bg-blue-600 hover:bg-blue-700 text-white shadow-lg shadow-blue-500/30 transition flex items-center gap-2">
                    <i class="fas fa-save"></i> {{ isset($car) ? 'Update Car Details' : 'Save Vehicle' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
