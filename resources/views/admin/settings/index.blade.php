@extends('admin.layouts.app')
@section('title', 'Global Settings')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-8">
            @csrf

            <!-- Contact Settings -->
            <div>
                <h3 class="text-xl font-bold text-gray-900 border-b pb-2 mb-4">Contact Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Support Phone Number</label>
                        <input type="text" name="contact_phone" value="{{ $settings['contact_phone'] ?? '+91 9876543210' }}" class="w-full border-gray-200 border px-4 py-3 rounded-xl focus:ring-blue-500 focus:border-blue-500 bg-gray-50">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Support Email Address</label>
                        <input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? 'support@bholacabs.com' }}" class="w-full border-gray-200 border px-4 py-3 rounded-xl focus:ring-blue-500 focus:border-blue-500 bg-gray-50">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Physical Address</label>
                        <textarea name="contact_address" rows="2" class="w-full border-gray-200 border px-4 py-3 rounded-xl focus:ring-blue-500 focus:border-blue-500 bg-gray-50">{{ $settings['contact_address'] ?? '123 Cab Center, New Delhi, India' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Social Media -->
            <div>
                <h3 class="text-xl font-bold text-gray-900 border-b pb-2 mb-4">Social Media Links</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2"><i class="fab fa-whatsapp text-green-500 mr-2"></i> WhatsApp Number (For Booking APIs)</label>
                        <input type="text" name="social_whatsapp" value="{{ $settings['social_whatsapp'] ?? '919876543210' }}" class="w-full border-gray-200 border px-4 py-3 rounded-xl focus:ring-blue-500 focus:border-blue-500 bg-gray-50">
                        <p class="text-xs text-gray-400 mt-1">Include country code without +</p>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2"><i class="fab fa-facebook text-blue-600 mr-2"></i> Facebook URL</label>
                        <input type="url" name="social_facebook" value="{{ $settings['social_facebook'] ?? '#' }}" class="w-full border-gray-200 border px-4 py-3 rounded-xl focus:ring-blue-500 focus:border-blue-500 bg-gray-50">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2"><i class="fab fa-twitter text-blue-400 mr-2"></i> Twitter (X) URL</label>
                        <input type="url" name="social_twitter" value="{{ $settings['social_twitter'] ?? '#' }}" class="w-full border-gray-200 border px-4 py-3 rounded-xl focus:ring-blue-500 focus:border-blue-500 bg-gray-50">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2"><i class="fab fa-instagram text-pink-500 mr-2"></i> Instagram URL</label>
                        <input type="url" name="social_instagram" value="{{ $settings['social_instagram'] ?? '#' }}" class="w-full border-gray-200 border px-4 py-3 rounded-xl focus:ring-blue-500 focus:border-blue-500 bg-gray-50">
                    </div>
                </div>
            </div>

            <!-- Dynamic Content (CMS Details) -->
            <div>
                <h3 class="text-xl font-bold text-gray-900 border-b pb-2 mb-4">Dynamic Page Contents</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">About Us Content</label>
                        <textarea name="page_about" rows="4" class="w-full border-gray-200 border px-4 py-3 rounded-xl focus:ring-blue-500 focus:border-blue-500 bg-gray-50">{{ $settings['page_about'] ?? 'Bholacabs is a premier car rental service dedicated to providing safe and comfortable journeys...' }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Terms of Use</label>
                        <textarea name="page_terms" rows="4" class="w-full border-gray-200 border px-4 py-3 rounded-xl focus:ring-blue-500 focus:border-blue-500 bg-gray-50">{{ $settings['page_terms'] ?? '1. Rentals are on a 24-hour basis... 2. Driver allowance is valid for trips beyond regional limits.' }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Privacy Policy</label>
                        <textarea name="page_privacy" rows="4" class="w-full border-gray-200 border px-4 py-3 rounded-xl focus:ring-blue-500 focus:border-blue-500 bg-gray-50">{{ $settings['page_privacy'] ?? 'We store your contact and booking data securely. We do not sell data to 3rd parties.' }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Refund Policy</label>
                        <textarea name="page_refund" rows="4" class="w-full border-gray-200 border px-4 py-3 rounded-xl focus:ring-blue-500 focus:border-blue-500 bg-gray-50">{{ $settings['page_refund'] ?? 'Cancellations made 24 hours prior to pickup are eligible for a 100% refund.' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- API Settings -->
            <div>
                <h3 class="text-xl font-bold text-gray-900 border-b pb-2 mb-4">API Settings</h3>
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Google Maps API Key</label>
                        <input type="text" name="google_maps_api_key" value="{{ $settings['google_maps_api_key'] ?? '' }}" class="w-full border-gray-200 border px-4 py-3 rounded-xl focus:ring-blue-500 focus:border-blue-500 bg-gray-50" placeholder="Enter your Google Maps API Key">
                        <p class="text-xs text-gray-400 mt-1">Required for distance calculation and location autocomplete.</p>
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-gray-100 flex justify-end">
                <button type="submit" class="px-8 py-4 rounded-xl font-bold bg-blue-600 hover:bg-blue-700 text-white shadow-lg shadow-blue-500/30 transition flex items-center gap-2">
                    <i class="fas fa-save"></i> Save Global Settings
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
