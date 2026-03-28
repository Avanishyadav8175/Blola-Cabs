@extends('layouts.app')

@section('content')
<div class="bg-gray-100 py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white p-10 md:p-16 rounded-3xl shadow-xl">
            <h1 class="text-4xl font-extrabold text-gray-900 mb-6 border-b pb-4">Privacy Policy</h1>
            <p class="text-xs text-gray-500 font-mono tracking-widest uppercase mb-10 text-right"><i class="fas fa-lock text-green-500 mr-2"></i>Secure Handling Since {{ date('Y') }}</p>
            
            <div class="prose prose-lg text-gray-600 prose-blue max-w-none">
                {!! nl2br(e($site_settings['page_privacy'] ?? 'We store your contact and booking data securely. We do not sell data to 3rd parties.')) !!}
            </div>
            
            <div class="mt-12 pt-8 border-t border-gray-100 italic text-gray-500 text-sm">
                If you have privacy-related concerns, please reach out via our contact page.
            </div>
        </div>
    </div>
</div>
@endsection
