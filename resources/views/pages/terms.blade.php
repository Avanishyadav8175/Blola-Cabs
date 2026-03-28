@extends('layouts.app')

@section('content')
<div class="bg-gray-100 py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white p-10 md:p-16 rounded-3xl shadow-xl">
            <h1 class="text-4xl font-extrabold text-gray-900 mb-6 border-b pb-4">Terms of Use</h1>
            <p class="text-xs text-gray-500 font-mono tracking-widest uppercase mb-10 text-right">Last Updated: {{ date('M Y') }}</p>
            
            <div class="prose prose-lg text-gray-600 prose-blue max-w-none">
                {!! nl2br(e($site_settings['page_terms'] ?? '1. Rentals are on a 24-hour basis... 2. Driver allowance is valid for trips beyond regional limits.')) !!}
            </div>
            
            <div class="border-t border-gray-100 mt-12 pt-8 text-center bg-gray-50 p-6 rounded-2xl">
                <i class="fas fa-file-contract text-blue-500 text-3xl mb-3"></i>
                <p class="text-gray-500 font-medium text-sm">By continuing to use our services, you agree to these legal terms.</p>
            </div>
        </div>
    </div>
</div>
@endsection
