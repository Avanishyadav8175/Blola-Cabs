@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-16 px-4">
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden text-center p-12 border border-gray-100 relative">
        <div class="absolute top-0 inset-x-0 h-4 bg-green-500"></div>

        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-check text-4xl text-green-500"></i>
        </div>
        
        <h2 class="text-3xl font-extrabold text-gray-900 mb-2">Booking Confirmed!</h2>
        <p class="text-gray-500 mb-10 text-lg">Thank you, <span class="font-bold text-gray-800">{{ $booking->customer_name }}</span>! Your reservation has been placed successfully.</p>

        <div class="bg-gray-50 rounded-xl p-8 mb-10 border border-gray-200 text-left relative overflow-hidden">
            <div class="absolute -right-10 -top-10 opacity-5">
                <i class="fas fa-file-invoice text-9xl"></i>
            </div>
            <div class="relative z-10 flex flex-col md:flex-row gap-8 justify-between">
                <div>
                    <span class="text-sm font-bold text-gray-400 uppercase tracking-widest block mb-4">Receipt Details</span>
                    
                    <div class="space-y-4">
                        <div>
                            <span class="text-gray-500 text-sm">Booking ID:</span>
                            <span class="font-mono font-bold text-gray-900 block mt-1">#REC{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        
                        <div>
                            <span class="text-gray-500 text-sm">Vehicle:</span>
                            <span class="font-bold text-blue-600 block mt-1">{{ $booking->car->name ?? 'Vehicle' }} <span class="text-gray-400 text-xs">({{ $booking->car->type ?? '' }})</span></span>
                        </div>
                        
                        <div>
                            <span class="text-gray-500 text-sm italic tracking-wide">Route:</span>
                            <span class="font-bold text-gray-900 block mt-1 tracking-tight">{{ $booking->pickup_location }} → {{ $booking->drop_location }}</span>
                            <span class="text-xs font-bold text-blue-600 block mt-1 uppercase tracking-widest">{{ number_format($booking->distance ?? 0, 2) }} KM Total</span>
                        </div>
                    </div>
                </div>
                
                <div class="border-t border-gray-200 md:border-t-0 md:border-l pt-6 md:pt-0 pl-0 md:pl-8 flex flex-col justify-end">
                    <span class="text-sm font-bold text-gray-400 uppercase tracking-widest block mb-2">Total Amount</span>
                    <span class="text-4xl font-extrabold text-gray-900 mb-2 tracking-tighter">₹{{ number_format($booking->total_price, 2) }}</span>
                    <span class="text-sm text-green-600 font-semibold flex items-center gap-1"><i class="fas fa-shield-alt"></i> Secure Payment Link Sent via SMS</span>
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('home') }}" class="px-8 py-4 rounded-xl font-bold bg-white text-gray-800 border-2 border-gray-200 hover:bg-gray-50 transition">
                Return to Home
            </a>
            <a href="https://wa.me/91XXXXXXXXXX?text=Hi Bholacabs! I would like to confirm my booking (ID: #{{ $booking->id }}). Vehicle: {{ $booking->car->name ?? '' }}, Pickup: {{ $booking->pickup_location }}" target="_blank" class="px-8 py-4 rounded-xl font-bold bg-green-500 hover:bg-green-600 text-white shadow-lg transition shadow-green-500/30 flex items-center justify-center gap-2">
                <i class="fab fa-whatsapp text-xl"></i> Chat on WhatsApp
            </a>
        </div>
    </div>
</div>
@endsection
