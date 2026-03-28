@extends('layouts.app')

@section('content')
<div class="bg-gray-100 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12">
        <div class="bg-white p-10 md:p-16 rounded-3xl shadow-xl">
            <h1 class="text-4xl font-extrabold text-gray-900 mb-6 border-b pb-4">Contact Us</h1>
            <p class="text-gray-600 mb-8 text-lg">Have a question about renting a vehicle? Need help with an existing booking? Our team is available 24/7 to assist you.</p>
            
            <div class="space-y-6">
                <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-xl">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 flex items-center justify-center rounded-full flex-shrink-0 text-xl"><i class="fas fa-phone"></i></div>
                    <div>
                        <h4 class="font-bold text-gray-900">Phone Support</h4>
                        <p class="text-gray-600 font-mono text-sm mt-1">{{ $site_settings['contact_phone'] ?? '+91 9876543210' }}</p>
                    </div>
                </div>

                <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-xl">
                    <div class="w-12 h-12 bg-green-100 text-green-600 flex items-center justify-center rounded-full flex-shrink-0 text-xl"><i class="fas fa-envelope"></i></div>
                    <div>
                        <h4 class="font-bold text-gray-900">Email Address</h4>
                        <p class="text-gray-600 text-sm mt-1"><a href="mailto:{{ $site_settings['contact_email'] ?? 'support@bholacabs.com' }}" class="text-blue-600 hover:underline">{{ $site_settings['contact_email'] ?? 'support@bholacabs.com' }}</a></p>
                    </div>
                </div>

                <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-xl">
                    <div class="w-12 h-12 bg-purple-100 text-purple-600 flex items-center justify-center rounded-full flex-shrink-0 text-xl"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <h4 class="font-bold text-gray-900">Headquarters</h4>
                        <p class="text-gray-600 text-sm mt-1">{!! nl2br(e($site_settings['contact_address'] ?? '123 Cab Center, New Delhi, India')) !!}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-gray-900 text-white p-10 md:p-16 rounded-3xl shadow-xl relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 text-9xl text-white/5"><i class="fas fa-envelope-open-text"></i></div>
            <div class="relative z-10">
                <h3 class="text-3xl font-extrabold mb-6 text-white border-b border-gray-800 pb-4">Drop us a message</h3>
                <form class="space-y-4">
                    <div>
                        <input type="text" placeholder="Your Full Name" class="w-full bg-gray-800 border-none px-4 py-3 rounded-xl focus:ring-blue-500 text-white placeholder-gray-500">
                    </div>
                    <div>
                        <input type="email" placeholder="Your Email Address" class="w-full bg-gray-800 border-none px-4 py-3 rounded-xl focus:ring-blue-500 text-white placeholder-gray-500">
                    </div>
                    <div>
                        <textarea placeholder="How can we help you?" rows="4" class="w-full bg-gray-800 border-none px-4 py-3 rounded-xl focus:ring-blue-500 text-white placeholder-gray-500"></textarea>
                    </div>
                    <button type="button" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-4 rounded-xl shadow-lg transition shadow-blue-500/30 text-lg">Send Message <i class="fas fa-paper-plane ml-2"></i></button>
                    <p class="text-xs text-gray-500 text-center mt-4">We usually respond within 24 hours.</p>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
