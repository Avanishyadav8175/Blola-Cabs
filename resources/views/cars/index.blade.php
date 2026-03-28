@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen pb-24">
    <!-- Simple Title Section -->
    <div class="bg-gray-900 py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-2 lg:px-4 text-center">
            <h1 class="text-2xl font-black text-white tracking-tight uppercase leading-none">Available <span class="text-blue-500"> Cars</span></h1>
            @if(isset($calculation['distance']) && $calculation['distance'])
                <p class="text-gray-400 mt-4 font-bold tracking-widest text-xs uppercase">
                    Trip from {{ $calculation['pickup'] }} to {{ $calculation['drop'] }} ({{ number_format($calculation['distance'], 0) }} KM)
                </p>
            @endif
        </div>
    </div>

    <!-- Main Results Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 relative z-10">

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @forelse($cars as $car)
            @php
                $calculatedFare = 0;
                $isCalculated = false;
                
                if (isset($calculation['distance']) && $calculation['distance'] && $calculation['distance'] > 0) {
                    $billableKms = max($calculation['distance'], $car->min_kms);
                    $calculatedFare = ($billableKms * $car->rate_per_km) + ($car->driver_allowance ?? 300);
                    $isCalculated = true;
                } else {
                    $calculatedFare = $car->price;
                    if ($calculatedFare <= 0 && $car->min_kms > 0) {
                        $calculatedFare = ($car->min_kms * $car->rate_per_km) + ($car->driver_allowance ?? 300);
                    }
                }
            @endphp
            <div class="bg-white rounded-[3rem] shadow-sm hover:shadow-2xl transition-all duration-500 overflow-hidden border border-gray-100 flex flex-col h-full group relative">
                <!-- Image Section -->
                <div class="h-56 overflow-hidden bg-white p-4 relative">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-50/20 via-transparent to-indigo-50/20"></div>
                    
                    <!-- Lowest Price Badge -->
                    <div class="absolute top-2 left-6 z-20 transform -rotate-12 select-none pointer-events-none drop-shadow-xl">
                        <div class="bg-red-600 text-white px-3 py-4 rounded-b-2xl font-black text-[10px] uppercase flex flex-col items-center leading-none border-x-2 border-b-2 border-red-700 shadow-lg">
                            <span class="mb-1 text-[8px] opacity-80">Guaranteed</span>
                            <span>LOWEST</span>
                            <span class="mt-1">PRICE</span>
                        </div>
                    </div>

                    @if($car->image)
                        <img src="{{ url($car->image) }}" alt="{{ $car->name }}" class="w-full h-full object-contain mix-blend-multiply group-hover:scale-110 transition-transform duration-700">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fas fa-car fa-5x text-gray-100"></i>
                        </div>
                    @endif
                    
                    <div class="absolute top-4 right-6 bg-white shadow-xl shadow-blue-900/5 text-blue-700 px-4 py-1.5 rounded-full font-black text-[10px] uppercase tracking-widest border border-blue-50">
                        {{ $car->type }}
                    </div>
                </div>
                
                <div class="px-8 pb-10 pt-4 flex flex-col flex-grow text-center">
                    <h3 class="text-3xl font-black text-gray-900 mb-1 tracking-tight group-hover:text-blue-600 transition-colors uppercase leading-none">{{ $car->name }}</h3>
                    <p class="text-gray-400 text-[10px] font-black uppercase tracking-[0.2em] mb-6">Assured Premium Ride</p>

                    <!-- Pricing Info -->
                    <div class="mb-8 p-6 rounded-[2rem] bg-slate-50 border border-slate-100 flex flex-col items-center justify-center shadow-inner">
                        <p class="text-[10px] text-gray-400 font-black uppercase tracking-widest mb-1 leading-none line-through">₹{{ number_format($calculatedFare * 1.2, 0) }}</p>
                        <div class="flex items-baseline justify-center gap-1.5">
                            <span class="text-sm font-black text-gray-900">₹</span>
                            <span class="text-4xl font-black text-blue-600 tracking-tighter">{{ number_format($calculatedFare, 0) }}</span>
                        </div>
                        <p class="mt-2 text-[10px] text-gray-400 font-black uppercase tracking-widest leading-none">
                            {{ $isCalculated ? 'Estimated Total Fare' : 'Starting Minimum Fare' }}
                        </p>
                    </div>

                    <!-- Breakdown table -->
                    <div class="flex flex-col gap-3 mb-8 w-full">
                        <div class="flex justify-between items-center text-[11px] font-bold py-1 border-b border-gray-50">
                            <span class="text-gray-500 uppercase flex items-center gap-2"><i class="fas fa-road text-blue-500 text-[10px]"></i> Included KM</span>
                            <span class="text-green-600 font-black">{{ number_format($isCalculated ? max($calculation['distance'], $car->min_kms) : $car->min_kms, 0) }} KM</span>
                        </div>
                        <div class="flex justify-between items-center text-[11px] font-bold py-1 border-b border-gray-100/50">
                            <span class="text-gray-500 uppercase flex items-center gap-2"><i class="fas fa-gas-pump text-blue-500 text-[10px]"></i> Extra Fare/KM</span>
                            <span class="text-gray-900">₹{{ number_format($car->rate_per_km, 2) }}</span>
                        </div>
                        <div class="flex justify-between items-center text-[11px] font-bold py-1 border-b border-gray-100/50">
                            <span class="text-gray-500 uppercase flex items-center gap-2"><i class="fas fa-file-invoice-dollar text-blue-500 text-[10px]"></i> Toll & Taxes</span>
                            <span class="text-blue-600 uppercase">Excluded*</span>
                        </div>
                        <div class="flex justify-between items-center text-[11px] font-bold py-1 border-b border-gray-100/50">
                            <span class="text-gray-500 uppercase flex items-center gap-2"><i class="fas fa-user-shield text-blue-500 text-[10px]"></i> Driver Allowance</span>
                            <span class="text-blue-600 uppercase">₹{{ number_format($car->driver_allowance ?? 300, 0) }} Included</span>
                        </div>
                        <div class="flex justify-between items-center text-[11px] font-bold py-1">
                            <span class="text-gray-500 uppercase flex items-center gap-2"><i class="fas fa-snowflake text-blue-500 text-[10px]"></i> AC Selection</span>
                            <span class="text-blue-600 uppercase">{{ ($car->is_ac ?? true) ? 'AC Included' : 'Non-AC' }}</span>
                        </div>
                        <button class="text-[9px] font-black text-gray-400 uppercase tracking-widest mt-2 hover:text-blue-600 transition-colors uppercase leading-none border-b border-dashed border-gray-200 self-center">Terms of Use</button>
                    </div>

                    <div class="mt-auto pt-4">
                        <a href="{{ route('booking.create', $car->id) }}?pickup={{ urlencode($calculation['pickup']) }}&drop={{ urlencode($calculation['drop']) }}&distance={{ $calculation['distance'] }}" class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-black py-5 px-6 rounded-[1.5rem] shadow-xl transition-all duration-300 transform active:scale-95 shadow-blue-500/30 text-sm uppercase tracking-widest">
                            Book This Ride <i class="fas fa-arrow-right ml-2 text-[10px]"></i>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full bg-white p-20 text-center rounded-[3rem] shadow-sm border border-gray-100">
                <div class="w-24 h-24 bg-red-50 text-red-600 rounded-full flex items-center justify-center mx-auto mb-8 text-4xl shadow-inner">
                    <i class="fas fa-search-minus"></i>
                </div>
                <h3 class="text-3xl font-black text-gray-900 mb-4 uppercase tracking-tight">No cars found</h3>
                <p class="text-gray-500 mb-10 max-w-md mx-auto leading-relaxed">We couldn't find any vehicles matching your criteria at the moment. Please try changing your route or vehicle type.</p>
                <a href="{{ route('home') }}" class="inline-flex justify-center bg-blue-600 hover:bg-blue-700 text-white font-black py-4 px-12 rounded-2xl shadow-xl shadow-blue-500/20 transition-all uppercase tracking-widest text-sm">
                    Modify Search
                </a>
            </div>
            @endforelse
        </div>
        
        <!-- FAQ Section for Results Page -->
        <div class="mt-32 max-w-4xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-extrabold text-gray-900 mb-4 tracking-tight uppercase">Trip <span class="text-blue-600">Assistance</span></h2>
                <p class="text-gray-500 text-lg">Common questions regarding outstation trips and pricing.</p>
            </div>
            <div class="space-y-4">
                <div class="group bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden hover:border-blue-100 transition-all duration-300">
                    <button class="w-full px-8 py-6 text-left flex justify-between items-center" onclick="this.nextElementSibling.classList.toggle('hidden'); this.querySelector('i').classList.toggle('rotate-180')">
                        <span class="font-bold text-gray-900 uppercase text-sm tracking-tight">Is local sightseeing included in outstation trip?</span>
                        <i class="fas fa-chevron-down text-gray-400 text-xs transition-transform duration-300"></i>
                    </button>
                    <div class="px-8 py-6 border-t border-gray-50 text-gray-500 text-sm hidden bg-blue-50/20">
                        Yes, sightseeing is generally allowed within the city limits of your destination. However, extended detours may attract extra KM charges as per the car's rate.
                    </div>
                </div>
                <div class="group bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden hover:border-blue-100 transition-all duration-300">
                    <button class="w-full px-8 py-6 text-left flex justify-between items-center" onclick="this.nextElementSibling.classList.toggle('hidden'); this.querySelector('i').classList.toggle('rotate-180')">
                        <span class="font-bold text-gray-900 uppercase text-sm tracking-tight">Are driver charges included in the price shown?</span>
                        <i class="fas fa-chevron-down text-gray-400 text-xs transition-transform duration-300"></i>
                    </button>
                    <div class="px-8 py-6 border-t border-gray-50 text-gray-500 text-sm hidden bg-blue-50/20">
                        Yes, the total fare shown includes driver allowance and base fuel. You do not need to arrange for driver food or accommodation during the trip.
                    </div>
                </div>
                <div class="group bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden hover:border-blue-100 transition-all duration-300">
                    <button class="w-full px-8 py-6 text-left flex justify-between items-center" onclick="this.nextElementSibling.classList.toggle('hidden'); this.querySelector('i').classList.toggle('rotate-180')">
                        <span class="font-bold text-gray-900 uppercase text-sm tracking-tight">How do I pay the balance amount?</span>
                        <i class="fas fa-chevron-down text-gray-400 text-xs transition-transform duration-300"></i>
                    </button>
                    <div class="px-8 py-6 border-t border-gray-50 text-gray-500 text-sm hidden bg-blue-50/20">
                        You can pay the advance amount online to confirm your booking, and the remaining balance can be paid directly to the driver at the end of your trip via cash or UPI.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
