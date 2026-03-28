@extends('layouts.app')

@section('content')
<div class="bg-gray-100 py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white p-10 md:p-16 rounded-3xl shadow-xl border-t-8 border-red-500">
            <h1 class="text-4xl font-extrabold text-gray-900 mb-6 border-b pb-4">Refund & Cancellation Policy</h1>
            
            <div class="prose prose-lg text-gray-600 prose-blue max-w-none">
                {!! nl2br(e($site_settings['page_refund'] ?? 'Cancellations made 24 hours prior to pickup are eligible for a 100% refund.')) !!}
            </div>
            
            <div class="mt-12 flex items-start gap-4 p-4 bg-red-50 rounded-xl border border-red-100 text-red-700">
                <i class="fas fa-exclamation-circle text-2xl mt-1"></i>
                <p class="text-sm font-medium">Please note that all refunds automatically process back to the original method of payment within 5-7 business days.</p>
            </div>
        </div>
    </div>
</div>
@endsection
