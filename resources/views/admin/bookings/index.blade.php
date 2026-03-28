@extends('admin.layouts.app')
@section('title', 'Manage Bookings')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">All Reservations</h2>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 text-gray-600 text-xs uppercase font-semibold">
                <tr>
                    <th class="py-4 px-6 border-b border-gray-100">Booking Info</th>
                    <th class="py-4 px-6 border-b border-gray-100">Customer Details</th>
                    <th class="py-4 px-6 border-b border-gray-100">Trip & Route Info</th>
                    <th class="py-4 px-6 border-b border-gray-100">Vehicle</th>
                    <th class="py-4 px-6 border-b border-gray-100">Fare</th>
                    <th class="py-4 px-6 border-b border-gray-100">Status</th>
                    <th class="py-4 px-6 border-b border-gray-100 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($bookings as $booking)
                <tr class="hover:bg-blue-50/50 transition duration-300 group">
                    <td class="py-4 px-6">
                        <span class="text-gray-900 font-extrabold block mb-1">#REC{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</span>
                        <span class="text-[10px] text-gray-400 bg-gray-100 px-2 py-1 rounded inline-block font-black uppercase tracking-widest">
                            {{ \Carbon\Carbon::parse($booking->booking_datetime)->format('d M y, h:i A') }}
                        </span>
                    </td>
                    <td class="py-4 px-6">
                        <div class="font-bold text-gray-900">{{ $booking->customer_name }}</div>
                        <div class="text-xs text-blue-600 font-bold mt-1 tracking-tight"><i class="fas fa-phone mr-1"></i>{{ $booking->customer_phone }}</div>
                    </td>
                    <td class="py-4 px-6">
                        <div class="flex flex-col gap-1">
                            <div class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                <span class="text-xs font-bold text-gray-700">{{ $booking->pickup_location }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                <span class="text-xs font-bold text-gray-400">{{ $booking->drop_location }}</span>
                            </div>
                            <div class="mt-1">
                                <span class="text-[10px] font-black text-blue-700 bg-blue-50 px-2 py-0.5 rounded border border-blue-100">{{ number_format($booking->distance, 2) }} KM</span>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        <div class="flex flex-col gap-1">
                            <div class="flex items-center gap-2 text-sm font-black text-gray-900">
                                <i class="fas fa-car text-blue-500"></i> {{ $booking->car->name ?? 'Vehicle' }}
                            </div>
                            <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest">
                                {{ $booking->is_ac ? 'AC Equipped' : 'Non-AC' }}
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        <span class="font-black text-gray-900 text-lg tracking-tighter">₹{{ number_format($booking->total_price, 0) }}</span>
                    </td>
                    <td class="py-4 px-6">
                        <form action="{{ route('admin.bookings.updateStatus', $booking->id) }}" method="POST" class="inline-block" onchange="this.submit()">
                            @csrf
                            @method('PUT')
                            <div class="relative inline-block w-full">
                                <select name="status" class="w-full text-[10px] font-black uppercase tracking-widest rounded-full py-2 px-4 border-0 shadow-sm transition-all cursor-pointer appearance-none outline-none ring-1 ring-gray-100 hover:ring-blue-500
                                    {{ $booking->status == 'pending' ? 'bg-amber-100 text-amber-700' : '' }}
                                    {{ $booking->status == 'confirmed' ? 'bg-blue-100 text-blue-700' : '' }}
                                    {{ $booking->status == 'completed' ? 'bg-emerald-100 text-emerald-700' : '' }}
                                    {{ $booking->status == 'cancelled' ? 'bg-rose-100 text-rose-700' : '' }}
                                ">
                                    <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>
                        </form>
                    </td>
                    <td class="py-4 px-6 text-right">
                        <button class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-600 bg-gray-100 hover:bg-gray-200 hover:text-gray-900 transition-colors duration-200" title="View Details">
                            <i class="fas fa-eye text-sm"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-10 text-center text-gray-500 font-medium">No bookings have been made yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($bookings->hasPages())
    <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
        {{ $bookings->links() }}
    </div>
    @endif
</div>
@endsection
