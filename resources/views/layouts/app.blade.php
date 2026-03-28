<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $site_settings['site_title'] ?? 'Bholacabs - Premium Car Rental' }}</title>
    <!-- Tailwind CSS CDN for styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <!-- Flatpickr (Premium Calendar) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Outfit', sans-serif; }
        
        /* High-End Clean Flatpickr Styling */
        .flatpickr-calendar {
            background: #ffffff !important;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
            border: 1px solid #f1f5f9 !important;
            border-radius: 24px !important;
            padding: 8px !important;
            width: 320px !important;
        }
        .flatpickr-day {
            border-radius: 12px !important;
            color: #1e293b !important;
            font-weight: 600 !important;
            height: 38px !important;
            line-height: 38px !important;
        }
        .flatpickr-day.today {
            border-color: #3b82f6 !important;
            color: #3b82f6 !important;
        }
        .flatpickr-day.selected {
            background: #2563eb !important;
            border-color: #2563eb !important;
            color: #ffffff !important;
            box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.4);
        }
        .flatpickr-current-month {
            padding: 20px 0 !important;
            font-size: 110% !important;
        }
        .flatpickr-weekday {
            color: #64748b !important;
            font-weight: 800 !important;
            text-transform: uppercase !important;
            font-size: 11px !important;
            letter-spacing: 0.1em !important;
        }
        .flatpickr-innerContainer {
            margin-top: 10px !important;
        }
        .flatpickr-time {
            border-top: 1px solid #f1f5f9 !important;
            margin-top: 10px !important;
            padding-top: 10px !important;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased flex flex-col min-h-screen">

    <!-- Top contact bar -->
    <div class="bg-gray-900 text-gray-300 text-xs py-2 hidden sm:block">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <div class="flex gap-4">
                <span><i class="fas fa-phone text-blue-400 mr-1"></i> {{ $site_settings['contact_phone'] ?? '+91 9876543210' }}</span>
                <span><i class="fas fa-envelope text-blue-400 mr-1"></i> {{ $site_settings['contact_email'] ?? 'support@bholacabs.com' }}</span>
            </div>
            <div class="flex gap-3">
                @if(isset($site_settings['social_facebook']) && $site_settings['social_facebook'] != '#')
                    <a href="{{ $site_settings['social_facebook'] }}" class="hover:text-blue-500 transition"><i class="fab fa-facebook-f"></i></a>
                @endif
                @if(isset($site_settings['social_twitter']) && $site_settings['social_twitter'] != '#')
                    <a href="{{ $site_settings['social_twitter'] }}" class="hover:text-blue-400 transition"><i class="fab fa-twitter"></i></a>
                @endif
                @if(isset($site_settings['social_instagram']) && $site_settings['social_instagram'] != '#')
                    <a href="{{ $site_settings['social_instagram'] }}" class="hover:text-pink-500 transition"><i class="fab fa-instagram"></i></a>
                @endif
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="bg-white shadow-md z-50 sticky top-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex justify-between items-center h-12">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-3xl font-extrabold text-blue-600 flex items-center gap-2 tracking-tight">
                        <i class="fas fa-taxi"></i> Bholacabs
                    </a>
                </div>
                <div class="hidden md:flex space-x-6 items-center">
                    <a href="{{ route('home') }}" class="text-gray-600 hover:text-blue-600 font-semibold transition">Home</a>
                    <a href="{{ route('about') }}" class="text-gray-600 hover:text-blue-600 font-semibold transition">About Us</a>
                    <a href="{{ route('cars.index') }}" class="text-gray-600 hover:text-blue-600 font-semibold transition">Our Cars</a>
                    <a href="{{ route('contact') }}" class="text-gray-600 hover:text-blue-600 font-semibold transition">Contact</a>
                    @if(isset($site_settings['social_whatsapp']) && $site_settings['social_whatsapp'] != '')
                    <a href="https://wa.me/{{ $site_settings['social_whatsapp'] }}" target="_blank" class="bg-green-500 text-white px-5 py-2.5 rounded-full font-bold shadow-lg shadow-green-500/30 hover:bg-green-600 hover:-translate-y-0.5 transition-all flex items-center gap-2">
                        <i class="fab fa-whatsapp text-lg"></i> Book on WhatsApp
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 border-t items-center mt-auto border-gray-800 text-white pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-12 border-b border-gray-800 pb-12">
            <!-- Brand -->
            <div class="md:col-span-1">
                <h3 class="text-3xl font-bold mb-4 flex items-center gap-2 tracking-tight"><i class="fas fa-taxi text-blue-500"></i> Bholacabs</h3>
                <p class="text-gray-400 text-sm leading-relaxed mb-6">Your trusted partner for safe, comfortable, and affordable outstation and local car rentals across the country.</p>
                <div class="flex space-x-4">
                    @if(isset($site_settings['social_facebook']) && $site_settings['social_facebook'] != '#')
                        <a href="{{ $site_settings['social_facebook'] }}" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-blue-600 hover:text-white transition"><i class="fab fa-facebook-f"></i></a>
                    @endif
                    @if(isset($site_settings['social_twitter']) && $site_settings['social_twitter'] != '#')
                        <a href="{{ $site_settings['social_twitter'] }}" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-blue-400 hover:text-white transition"><i class="fab fa-twitter"></i></a>
                    @endif
                    @if(isset($site_settings['social_instagram']) && $site_settings['social_instagram'] != '#')
                        <a href="{{ $site_settings['social_instagram'] }}" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-pink-500 hover:text-white transition"><i class="fab fa-instagram"></i></a>
                    @endif
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-lg font-bold mb-6 text-white tracking-wide uppercase">Quick Links</h4>
                <ul class="space-y-3 text-sm text-gray-400">
                    <li><a href="{{ route('home') }}" class="hover:text-blue-400 transition flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-blue-500"></i> Home</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-blue-400 transition flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-blue-500"></i> About Us</a></li>
                    <li><a href="{{ route('cars.index') }}" class="hover:text-blue-400 transition flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-blue-500"></i> Cars Fleet</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-blue-400 transition flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-blue-500"></i> Contact Us</a></li>
                </ul>
            </div>

            <!-- Legal & Info -->
            <div>
                <h4 class="text-lg font-bold mb-6 text-white tracking-wide uppercase">Legal Information</h4>
                <ul class="space-y-3 text-sm text-gray-400">
                    <li><a href="{{ route('terms') }}" class="hover:text-blue-400 transition flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-blue-500"></i> Terms of Use</a></li>
                    <li><a href="{{ route('privacy') }}" class="hover:text-blue-400 transition flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-blue-500"></i> Privacy Policy</a></li>
                    <li><a href="{{ route('refund') }}" class="hover:text-blue-400 transition flex items-center gap-2"><i class="fas fa-chevron-right text-[10px] text-blue-500"></i> Refund Policy</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h4 class="text-lg font-bold mb-6 text-white tracking-wide uppercase">Get in Touch</h4>
                <ul class="space-y-4 text-sm text-gray-400">
                    <li class="flex items-start gap-3">
                        <i class="fas fa-map-marker-alt text-blue-500 mt-1"></i>
                        <span>{!! nl2br(e($site_settings['contact_address'] ?? '123 Cab Center, New Delhi, India')) !!}</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fas fa-phone-alt text-green-500"></i>
                        <span class="font-mono">{{ $site_settings['contact_phone'] ?? '+91 9876543210' }}</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fas fa-envelope text-blue-400"></i>
                        <a href="mailto:{{ $site_settings['contact_email'] ?? 'support@bholacabs.com' }}" class="hover:text-white transition">{{ $site_settings['contact_email'] ?? 'support@bholacabs.com' }}</a>
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8 flex flex-col md:flex-row justify-between items-center text-xs text-gray-500 font-medium">
            <p>&copy; {{ date('Y') }} Bholacabs. All rights reserved.</p>
            <div class="flex gap-4 mt-4 md:mt-0">
                <span>Designed for premium ride experiences.</span>
            </div>
        </div>
    </footer>

</body>
</html>
