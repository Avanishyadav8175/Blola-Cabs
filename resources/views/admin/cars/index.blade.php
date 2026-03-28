@extends('admin.layouts.app')
@section('title', 'Manage Fleet')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Our Cars Fleet</h2>
    <a href="{{ route('admin.cars.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold transition shadow-lg shadow-blue-500/30 flex items-center gap-2">
        <i class="fas fa-plus"></i> Add New Car
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 text-gray-600 text-xs uppercase font-semibold">
                <tr>
                    <th class="py-4 px-6 border-b border-gray-100">Car Details</th>
                    <th class="py-4 px-6 border-b border-gray-100">Equipment</th>
                    <th class="py-4 px-6 border-b border-gray-100">Pricing Rules</th>
                    <th class="py-4 px-6 border-b border-gray-100">Status</th>
                    <th class="py-4 px-6 border-b border-gray-100 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($cars as $car)
                <tr class="hover:bg-blue-50/30 transition-all duration-300 group {{ !$car->is_active ? 'opacity-60 grayscale-[0.5]' : '' }}">
                    <td class="py-4 px-6">
                        <div class="flex items-center gap-4">
                            @if($car->image)
                                <div class="relative w-24 h-16 rounded-2xl overflow-hidden shadow-sm group-hover:scale-110 transition-transform duration-500 border border-gray-100">
                                    <img src="{{ $car->image }}" alt="{{ $car->name }}" class="w-full h-full object-cover">
                                    @if($car->is_ac)
                                        <div class="absolute top-1 right-1 bg-blue-500 text-white text-[8px] font-black px-1.5 py-0.5 rounded-full uppercase tracking-tighter shadow-lg">AC Car</div>
                                    @endif
                                </div>
                            @else
                                <div class="w-24 h-16 bg-gray-100 rounded-2xl flex items-center justify-center border border-dashed border-gray-300 text-gray-400">
                                    <i class="fas fa-car-side text-2xl opacity-30"></i>
                                </div>
                            @endif
                            <div>
                                <h4 class="font-black text-gray-900 leading-tight group-hover:text-blue-600 transition-colors">{{ $car->name }}</h4>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">{{ $car->type }}</span>
                                    <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                                    <span class="text-[10px] font-black text-blue-600 uppercase tracking-widest">{{ $car->fuel_type ?? 'Petrol' }}</span>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        <div class="flex flex-col gap-1.5">
                            <span class="text-xs font-bold text-gray-700 flex items-center gap-2">
                                <i class="fas fa-users text-gray-300 text-[10px]"></i> {{ $car->seating }} Passengers
                            </span>
                            <span class="text-xs font-bold text-gray-700 flex items-center gap-2">
                                <i class="fas fa-snowflake text-blue-300 text-[10px]"></i> {{ $car->is_ac ? 'Climate Control' : 'Standard' }}
                            </span>
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        <div class="flex flex-col gap-1">
                            <div class="flex items-baseline gap-1">
                                <span class="text-lg font-black text-gray-900 tracking-tighter">₹{{ number_format($car->rate_per_km, 1) }}</span>
                                <span class="text-[9px] font-black text-gray-400 uppercase tracking-tighter">/ KM</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-[9px] font-black text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded">Min {{ $car->min_kms }}KM</span>
                                <span class="text-[9px] font-black text-indigo-600 bg-indigo-50 px-1.5 py-0.5 rounded">Allow ₹{{ (int)$car->driver_allowance }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        @if($car->is_active)
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                                <span class="text-[10px] font-black text-green-600 uppercase tracking-[0.15em]">Live on Site</span>
                            </div>
                        @else
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-gray-400"></span>
                                <span class="text-[10px] font-black text-gray-400 uppercase tracking-[0.15em]">Hidden</span>
                            </div>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-right space-x-2">
                        <a href="{{ route('admin.cars.edit', $car->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-blue-600 bg-blue-50 hover:bg-blue-600 hover:text-white transition-colors duration-200" title="Edit">
                            <i class="fas fa-pen text-sm"></i>
                        </a>
                        <form action="{{ route('admin.cars.destroy', $car->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this car?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-red-600 bg-red-50 hover:bg-red-600 hover:text-white transition-colors duration-200" title="Delete">
                                <i class="fas fa-trash text-sm"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-10 text-center text-gray-500 font-medium">No cars available. Click 'Add New Car' to build your fleet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($cars->hasPages())
    <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
        {{ $cars->links() }}
    </div>
    @endif
</div>
@endsection
