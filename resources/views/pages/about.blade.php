@extends('layouts.app')

@section('content')
<div class="bg-gray-100 py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white p-10 md:p-16 rounded-3xl shadow-xl">
            <h1 class="text-4xl font-extrabold text-gray-900 mb-6 border-b pb-4">About Bholacabs</h1>
            
            <div class="prose prose-lg text-gray-600 prose-blue max-w-none">
                {!! nl2br(e($site_settings['page_about'] ?? 'Bholacabs is a premier car rental platform committed to safety, comfort, and reliability.')) !!}
            </div>

            <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-6 bg-blue-50 rounded-2xl">
                    <i class="fas fa-shield-alt text-4xl text-blue-500 mb-4"></i>
                    <h3 class="font-bold text-gray-900">Safe & Secure</h3>
                    <p class="text-sm text-gray-500 mt-2">All our vehicles are regularly inspected.</p>
                </div>
                <div class="text-center p-6 bg-green-50 rounded-2xl">
                    <i class="fas fa-wallet text-4xl text-green-500 mb-4"></i>
                    <h3 class="font-bold text-gray-900">Best Pricing</h3>
                    <p class="text-sm text-gray-500 mt-2">Transparent cost without hidden fees.</p>
                </div>
                <div class="text-center p-6 bg-purple-50 rounded-2xl">
                    <i class="fas fa-headset text-4xl text-purple-500 mb-4"></i>
                    <h3 class="font-bold text-gray-900">24/7 Support</h3>
                    <p class="text-sm text-gray-500 mt-2">Always ready to help you on your trip.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
