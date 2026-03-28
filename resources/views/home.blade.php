@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="relative bg-gradient-to-r from-blue-700 to-indigo-900 bg-cover bg-center h-[600px] overflow-hidden">
    <div class="absolute inset-0 bg-black/40"></div>
    <!-- Make sure to add a real background image when deploying -->
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?q=80&w=2070&auto=format&fit=crop" class="w-full h-full object-cover opacity-60 mix-blend-overlay" alt="Car Background">
    </div>
    
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center">
        <div class="w-full lg:w-1/2">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-500/20 backdrop-blur-md border border-white/20 text-blue-200 text-sm font-bold mb-6 animate-pulse">
                <span class="w-2 h-2 rounded-full bg-blue-400"></span> Trustworthy & Reliable Service
            </div>
            <h1 class="text-5xl md:text-7xl font-extrabold text-white leading-[1.1] mb-6 drop-shadow-2xl">
                Reliable <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-300 to-indigo-200">Taxi Service</span> <br> for Your Journey
            </h1>
            <p class="text-xl text-blue-50/90 mb-10 max-w-lg drop-shadow leading-relaxed">Experience a premium ride at affordable rates starting from <span class="text-white font-bold underline decoration-blue-400">₹1750</span>. Your comfort, our priority.</p>
            <div class="flex flex-wrap gap-4">
                <a href="#fleet" class="px-8 py-4 bg-white text-blue-700 font-bold rounded-2xl shadow-xl hover:bg-blue-50 transition-all transform hover:-translate-y-1">Explore Fleet</a>
                <a href="{{ route('contact') }}" class="px-8 py-4 bg-transparent border-2 border-white/30 backdrop-blur-sm text-white font-bold rounded-2xl hover:bg-white/10 transition-all">Support 24/7</a>
            </div>
        </div>

        <!-- Booking Form Widget -->
        <div class="hidden lg:block lg:w-1/2 justify-end">
            <div class="bg-white/95 backdrop-blur-sm p-8 rounded-2xl shadow-2xl ml-auto w-full max-w-md">
                <h3 class="text-2xl font-bold mb-6 text-gray-800 text-center">Quick Search</h3>
                <form action="{{ route('cars.index') }}" method="GET" class="space-y-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2"><i class="fas fa-map-marker-alt text-blue-500 mr-2"></i>Pickup Location</label>
                        <input type="text" name="pickup" value="Saharanpur" readonly class="w-full border-gray-200 bg-gray-100 border px-4 py-3 rounded-xl focus:ring-blue-500 focus:border-blue-500 transition shadow-sm cursor-not-allowed" placeholder="Saharanpur">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2"><i class="fas fa-map-pin text-red-500 mr-2"></i>Drop Location (Pan India)</label>
                        <input type="text" id="drop_location" name="drop" required class="w-full border-gray-300 border px-4 py-3 rounded-xl focus:ring-blue-500 focus:border-blue-500 transition shadow-sm" placeholder="Enter destination (Anywhere in India)">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2"><i class="far fa-calendar-alt text-green-500 mr-2"></i>Pickup Date & Time</label>
                        <input type="text" name="datetime" required class="datetime-picker w-full border-gray-300 border px-4 py-3 rounded-xl focus:ring-blue-500 focus:border-blue-500 transition shadow-sm bg-gray-50/50" placeholder="Select Journey Date">
                    </div>
                    <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-extrabold py-4 px-4 rounded-xl shadow-lg transform hover:-translate-y-1 transition-all duration-300 mt-6 text-xl">
                        Search Cars <i class="fas fa-arrow-right ml-2 text-sm"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Form -->
<div class="lg:hidden bg-white/95 backdrop-blur-md p-6 shadow-2xl -mt-10 mx-4 relative z-20 rounded-3xl border border-gray-100">
    <div class="flex items-center gap-3 mb-6">
        <div class="w-10 h-10 bg-blue-600 text-white rounded-xl flex items-center justify-center text-lg shadow-lg">
            <i class="fas fa-search"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-800">Quick Search</h3>
    </div>
    <form action="{{ route('cars.index') }}" method="GET" class="space-y-4">
        <div class="relative">
            <i class="fas fa-map-marker-alt absolute left-4 top-1/2 -translate-y-1/2 text-blue-500"></i>
            <input type="text" name="pickup" value="Saharanpur" readonly class="w-full border-gray-100 border pl-12 pr-4 py-4 rounded-2xl bg-gray-50 text-gray-700 font-semibold cursor-not-allowed" placeholder="Saharanpur">
        </div>
        <div class="relative">
            <i class="fas fa-map-pin absolute left-4 top-1/2 -translate-y-1/2 text-red-500"></i>
            <input type="text" id="mobile_drop_location" name="drop" required class="w-full border-gray-200 border pl-12 pr-4 py-4 rounded-2xl bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm" placeholder="Drop Location (Anywhere in India)">
        </div>
        <div class="relative">
            <i class="far fa-calendar-alt absolute left-4 top-1/2 -translate-y-1/2 text-green-500"></i>
            <input type="text" name="datetime" required class="datetime-picker w-full border-gray-200 border pl-12 pr-4 py-4 rounded-2xl bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm" placeholder="Select Date & Time">
        </div>
        <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-indigo-700 text-white font-black py-4 rounded-2xl shadow-xl shadow-blue-500/30 active:scale-95 transition-all text-lg">
            Search Available Cars
        </button>
    </form>
</div>

@if(isset($site_settings['google_maps_api_key']) && $site_settings['google_maps_api_key'] != '')
<script src="https://maps.googleapis.com/maps/api/js?key={{ $site_settings['google_maps_api_key'] }}&libraries=places"></script>
<script>
    function initAutocomplete() {
        var input = document.getElementById('drop_location');
        var mobileInput = document.getElementById('mobile_drop_location');
        
        var options = {
            componentRestrictions: {country: "in"},
            fields: ["address_components", "geometry", "name"],
            strictBounds: false,
        };

        if (input) new google.maps.places.Autocomplete(input, options);
        if (mobileInput) new google.maps.places.Autocomplete(mobileInput, options);
    }
    google.maps.event.addDomListener(window, 'load', initAutocomplete);
</script>
@endif

<script>
    // Initialize Flatpickr (Premium Calendar)
    document.addEventListener('DOMContentLoaded', function() {
        flatpickr(".datetime-picker", {
            enableTime: true,
            dateFormat: "Y-m-d H:i",
            altInput: true,
            altFormat: "F j, Y - h:i K",
            minDate: "today",
            static: false, // Change to false for better floating behavior
            time_24hr: false,
            disableMobile: true, // Force the custom calendar on mobile for better design
            altInputClass: "datetime-picker w-full border-gray-300 border px-4 py-3 rounded-xl focus:ring-blue-500 focus:border-blue-500 transition shadow-sm bg-gray-50/50 cursor-pointer"
        });
    });
</script>

<!-- Why Choose Us -->
<div class="py-24 bg-white relative overflow-hidden">
    <!-- Background Accents -->
    <div class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/2 w-[500px] h-[500px] bg-blue-50 rounded-full blur-[100px] opacity-50"></div>
    <div class="absolute bottom-0 left-0 translate-y-1/2 -translate-x-1/2 w-[400px] h-[400px] bg-indigo-50 rounded-full blur-[80px] opacity-50"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-extrabold text-gray-900 mb-4 tracking-tight">Why Choose <span class="text-blue-600">Bholacabs?</span></h2>
            <p class="text-gray-500 text-lg max-w-2xl mx-auto">We redefine transportation by combining reliability with premium comfort.</p>
        </div>

        <style>
            .hide-scrollbar::-webkit-scrollbar { display: none; }
            .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        </style>
        <div class="flex md:grid md:grid-cols-3 gap-6 md:gap-10 overflow-x-auto md:overflow-visible pb-12 md:pb-0 snap-x snap-mandatory scroll-smooth hide-scrollbar px-4 -mx-4">
            <div class="flex-shrink-0 w-[85vw] md:w-auto snap-center bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100 hover:shadow-xl hover:border-blue-100 transition-all duration-500 group">
                <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-2xl text-blue-600 mb-8 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300 transform group-hover:rotate-12 group-hover:scale-110 shadow-sm">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h4 class="text-xl font-bold text-gray-900 mb-4 tracking-tight">Safe & Secure</h4>
                <p class="text-gray-500 text-sm leading-relaxed">Verified drivers and real-time tracking for every journey you take with us.</p>
            </div>
            
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100 hover:shadow-xl hover:border-green-100 transition-all duration-500 group md:mt-12">
                <div class="w-16 h-16 bg-green-50 rounded-2xl flex items-center justify-center text-2xl text-green-600 mb-8 group-hover:bg-green-600 group-hover:text-white transition-all duration-300 transform group-hover:-rotate-12 group-hover:scale-110 shadow-sm">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <h4 class="text-xl font-bold text-gray-900 mb-4 tracking-tight">Best Prices</h4>
                <p class="text-gray-500 text-sm leading-relaxed">Transparent pricing with no hidden costs or surprise surcharges, guaranteed.</p>
            </div>

            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100 hover:shadow-xl hover:border-purple-100 transition-all duration-500 group">
                <div class="w-16 h-16 bg-purple-50 rounded-2xl flex items-center justify-center text-2xl text-purple-600 mb-8 group-hover:bg-purple-600 group-hover:text-white transition-all duration-300 transform group-hover:rotate-12 group-hover:scale-110 shadow-sm">
                    <i class="fas fa-headset"></i>
                </div>
                <h4 class="text-xl font-bold text-gray-900 mb-4 tracking-tight">24/7 Support</h4>
                <p class="text-gray-500 text-sm leading-relaxed">Dedicated customer assistance available round the clock for your peace of mind.</p>
            </div>

            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100 hover:shadow-xl hover:border-orange-100 transition-all duration-500 group md:mt-12">
                <div class="w-16 h-16 bg-orange-50 rounded-2xl flex items-center justify-center text-2xl text-orange-600 mb-8 group-hover:bg-orange-600 group-hover:text-white transition-all duration-300 transform group-hover:-rotate-12 group-hover:scale-110 shadow-sm">
                    <i class="fas fa-star"></i>
                </div>
                <h4 class="text-xl font-bold text-gray-900 mb-4 tracking-tight">Premium Fleet</h4>
                <p class="text-gray-500 text-sm leading-relaxed">Well-maintained, sanitized cars ranging from Hatchbacks to Luxury SUVs.</p>
            </div>
        </div>
    </div>
</div>

<!-- Fleet Categories -->
<div id="fleet" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 relative">
    <div class="absolute -left-20 top-0 w-64 h-64 bg-blue-100 rounded-full blur-[80px] opacity-30"></div>
    <div class="text-center mb-16">
        <h2 class="text-4xl font-extrabold text-gray-900 mb-4 tracking-tight">Meet Our Fleet</h2>
        <p class="text-gray-500 text-lg max-w-2xl mx-auto">Choose the perfect vehicle for your needs from our top-quality selection.</p>
        <div class="w-24 h-1 bg-blue-500 mx-auto mt-6 rounded-full"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
        <!-- 5 Seater -->
        <div class="bg-white rounded-[2.5rem] shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 group border border-gray-100 flex flex-col h-full">
            <div class="h-52 overflow-hidden relative">
                <img src="fiveseters.png" alt="Premium 5 Seater" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-[1.5s]">
                <div class="absolute top-4 right-4 bg-white/95 backdrop-blur text-blue-700 px-4 py-1.5 rounded-full font-bold shadow-sm text-xs border border-blue-50">Most Popular</div>
            </div>
            <div class="p-6 flex flex-col flex-grow">
                <div class="mb-4">
                    <h3 class="text-xl font-black text-gray-900 mb-1 tracking-tight">Premium 5 Seater</h3>
                    <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Creta, Nexon or similar</p>
                </div>
                
                <div class="flex items-center gap-4 mb-6 text-xs text-gray-500 bg-gray-50/50 p-3 rounded-2xl border border-gray-100">
                    <span class="flex items-center"><i class="fas fa-users text-blue-500 mr-2"></i> 5 Seats</span>
                    <span class="flex items-center"><i class="fas fa-snowflake text-blue-500 mr-2"></i> AC</span>
                    <span class="flex items-center"><i class="fas fa-suitcase text-blue-500 mr-2"></i> 2 Bags</span>
                </div>
                
                <!-- Service Plans -->
                <div class="mb-8 overflow-hidden">
                    <div class="flex flex-wrap gap-2">
                        <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 text-[9px] font-black uppercase tracking-widest border border-blue-100">A - Local</span>
                        <span class="px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-[9px] font-black uppercase tracking-widest border border-indigo-100">B - Same Day</span>
                        <span class="px-2.5 py-1 rounded-lg bg-purple-50 text-purple-700 text-[9px] font-black uppercase tracking-widest border border-purple-100">C - More Days</span>
                        <span class="px-2.5 py-1 rounded-lg bg-orange-50 text-orange-700 text-[9px] font-black uppercase tracking-widest border border-orange-100">D - Airport</span>
                        <span class="px-2.5 py-1 rounded-lg bg-green-50 text-green-700 text-[9px] font-black uppercase tracking-widest border border-green-100">E - One Way</span>
                    </div>
                </div>

                <div class="flex gap-3 mt-auto">
                    <a href="{{ route('cars.index', ['seating' => 5]) }}" class="flex-1 text-center bg-gray-50 hover:bg-gray-100 text-gray-700 font-bold py-3.5 px-4 rounded-2xl transition-all border border-gray-100 text-sm">
                        Details
                    </a>
                    <a href="{{ route('cars.index') }}" class="flex-[1.5] text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 px-4 rounded-2xl shadow-lg shadow-blue-500/20 transition-all text-sm">
                        Book Now
                    </a>
                </div>
            </div>
        </div>

        <!-- 7 Seater -->
        <div class="bg-white rounded-[2.5rem] shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 group border border-gray-100 flex flex-col h-full">
            <div class="h-52 overflow-hidden relative">
                <img src="sevenseaters.png" alt="Spacious 7 Seater" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-[1.5s]">
                <div class="absolute top-4 right-4 bg-white/95 backdrop-blur text-indigo-700 px-4 py-1.5 rounded-full font-bold shadow-sm text-xs border border-indigo-50">Best for Family</div>
            </div>
            <div class="p-6 flex flex-col flex-grow">
                <div class="mb-4">
                    <h3 class="text-xl font-black text-gray-900 mb-1 tracking-tight">Spacious 7/8 Seater</h3>
                    <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Innova Crysta, Tempo Traveller</p>
                </div>
                
                <div class="flex items-center gap-4 mb-6 text-xs text-gray-500 bg-gray-50/50 p-3 rounded-2xl border border-gray-100">
                    <span class="flex items-center"><i class="fas fa-users text-indigo-500 mr-2"></i> 7+ Seats</span>
                    <span class="flex items-center"><i class="fas fa-snowflake text-indigo-500 mr-2"></i> AC</span>
                    <span class="flex items-center"><i class="fas fa-suitcase text-indigo-500 mr-2"></i> 4+ Bags</span>
                </div>
                
                <!-- Service Plans -->
                <div class="mb-8 overflow-hidden">
                    <div class="flex flex-wrap gap-2">
                        <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 text-[9px] font-black uppercase tracking-widest border border-blue-100">A - Local</span>
                        <span class="px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-[9px] font-black uppercase tracking-widest border border-indigo-100">B - Same Day</span>
                        <span class="px-2.5 py-1 rounded-lg bg-purple-50 text-purple-700 text-[9px] font-black uppercase tracking-widest border border-purple-100">C - More Days</span>
                        <span class="px-2.5 py-1 rounded-lg bg-orange-50 text-orange-700 text-[9px] font-black uppercase tracking-widest border border-orange-100">D - Airport</span>
                        <span class="px-2.5 py-1 rounded-lg bg-green-50 text-green-700 text-[9px] font-black uppercase tracking-widest border border-green-100">E - One Way</span>
                    </div>
                </div>

                <div class="flex gap-3 mt-auto">
                    <a href="{{ route('cars.index', ['seating' => 7]) }}" class="flex-1 text-center bg-gray-50 hover:bg-gray-100 text-gray-700 font-bold py-3.5 px-4 rounded-2xl transition-all border border-gray-100 text-sm">
                        Details
                    </a>
                    <a href="{{ route('cars.index') }}" class="flex-[1.5] text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 px-4 rounded-2xl shadow-lg shadow-blue-500/20 transition-all text-sm">
                        Book Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Popular Travel Packages -->
<div class="bg-slate-50 py-24 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-96 h-96 bg-blue-100/50 rounded-full blur-3xl -mr-48 -mt-48"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-indigo-100/50 rounded-full blur-3xl -ml-48 -mb-48"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
            <div class="max-w-2xl">
                <h2 class="text-4xl font-extrabold text-gray-900 mb-4 tracking-tight">Curated <span class="text-blue-600">Travel Packages</span></h2>
                <p class="text-gray-500 text-lg">Hand-picked destinations and routes designed for the ultimate road trip experience at fixed, transparent prices.</p>
            </div>
            <a href="{{ route('cars.index') }}" class="text-blue-600 font-bold flex items-center gap-2 hover:gap-3 transition-all">
                Explore All Packages <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Package 1 -->
            <div class="group bg-white rounded-[2.5rem] shadow-sm hover:shadow-2xl transition-all duration-500 overflow-hidden border border-gray-100 flex flex-col h-full">
                <div class="h-56 overflow-hidden relative">
                    <img src="https://media.tacdn.com/media/attractions-splice-spp-674x446/16/4a/45/a5.jpg" alt="Agra Tour" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute top-4 left-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-xs font-bold text-blue-700 shadow-sm">Popular Choice</div>
                </div>
                <div class="p-8 flex flex-col flex-grow">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors">Agra City Tour</h3>
                        <span class="text-blue-600 font-black text-lg">₹2,999</span>
                    </div>
                    <p class="text-gray-500 text-sm mb-6 leading-relaxed line-clamp-2">Visit the Taj Mahal and Agra Fort with our comfortable one-day package including fuel.</p>
                    <div class="mt-auto pt-6 border-t border-gray-50 flex justify-between items-center">
                        <span class="flex items-center text-[10px] font-black uppercase tracking-widest text-gray-400"><i class="fas fa-route mr-2 text-blue-500"></i> Round Trip</span>
                        <a href="{{ route('contact') }}" class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-all"><i class="fas fa-chevron-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Package 2 -->
            <div class="group bg-white rounded-[2.5rem] shadow-sm hover:shadow-2xl transition-all duration-500 overflow-hidden border border-gray-100 flex flex-col h-full">
                <div class="h-56 overflow-hidden relative">
                    <img src="https://assets.cntraveller.in/photos/6616741d35022694df6d7554/16:9/w_1024%2Cc_limit/D3R4PJ.jpg" alt="Rishikesh" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute top-4 left-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-xs font-bold text-blue-700 shadow-sm">Adventure</div>
                </div>
                <div class="p-8 flex flex-col flex-grow">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors">Rishikesh Bliss</h3>
                        <span class="text-blue-600 font-black text-lg">₹3,499</span>
                    </div>
                    <p class="text-gray-500 text-sm mb-6 leading-relaxed line-clamp-2">Experience rafting and spiritual serenity in the foothills of Himalayas with verified drivers.</p>
                    <div class="mt-auto pt-6 border-t border-gray-50 flex justify-between items-center">
                        <span class="flex items-center text-[10px] font-black uppercase tracking-widest text-gray-400"><i class="fas fa-mountain mr-2 text-blue-500"></i> Gateway</span>
                        <a href="{{ route('contact') }}" class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-all"><i class="fas fa-chevron-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Package 3 -->
            <div class="group bg-white rounded-[2.5rem] shadow-sm hover:shadow-2xl transition-all duration-500 overflow-hidden border border-gray-100 flex flex-col h-full">
                <div class="h-56 overflow-hidden relative">
                    <img src="https://assets.vogue.in/photos/5ce41ea8b803113d138f5cd2/16:9/w_1920,h_1080,c_limit/Jaipur-Travel-Shopping-Restaurants.jpg" alt="Jaipur" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute top-4 left-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-xs font-bold text-blue-700 shadow-sm">Culture</div>
                </div>
                <div class="p-8 flex flex-col flex-grow">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors">Royal Jaipur</h3>
                        <span class="text-blue-600 font-black text-lg">₹4,999</span>
                    </div>
                    <p class="text-gray-500 text-sm mb-6 leading-relaxed line-clamp-2">Explore the Pink City's palaces and forts with our premium chauffeurs who know the city.</p>
                    <div class="mt-auto pt-6 border-t border-gray-50 flex justify-between items-center">
                        <span class="flex items-center text-[10px] font-black uppercase tracking-widest text-gray-400"><i class="fas fa-university mr-2 text-blue-500"></i> Heritage</span>
                        <a href="{{ route('contact') }}" class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-all"><i class="fas fa-chevron-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Package 4 -->
            <div class="group bg-white rounded-[2.5rem] shadow-sm hover:shadow-2xl transition-all duration-500 overflow-hidden border border-gray-100 flex flex-col h-full">
                <div class="h-56 overflow-hidden relative">
                    <img src="https://www.sterlingholidays.com/blog/wp-content/uploads/2025/12/niloy-banerjee-w2uhp5VrF8M-unsplash-scaled.jpg" alt="Manali" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute top-4 left-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-xs font-bold text-blue-700 shadow-sm">Long Trip</div>
                </div>
                <div class="p-8 flex flex-col flex-grow">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors">Manali Escapade</h3>
                        <span class="text-blue-600 font-black text-lg">₹12,499</span>
                    </div>
                    <p class="text-gray-500 text-sm mb-6 leading-relaxed line-clamp-2">A luxury journey to the snow-capped peaks of Himachal Pradesh in our premium SUVs.</p>
                    <div class="mt-auto pt-6 border-t border-gray-50 flex justify-between items-center">
                        <span class="flex items-center text-[10px] font-black uppercase tracking-widest text-gray-400"><i class="fas fa-snowflake mr-2 text-blue-500"></i> Himalayan</span>
                        <a href="{{ route('contact') }}" class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-all"><i class="fas fa-chevron-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Booking Process -->
<div class="py-24 bg-white border-y border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-20">
            <h2 class="text-4xl font-extrabold text-gray-900 mb-4 tracking-tight">How to Book in <span class="text-blue-600">3 Seconds</span></h2>
            <p class="text-gray-500 text-lg">Our streamlined booking process is designed for your convenience.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-16 relative">
            <!-- Connector Line -->
            <div class="hidden md:block absolute top-12 left-1/4 right-1/4 h-0.5 bg-gradient-to-r from-blue-100 via-blue-500 to-blue-100"></div>
            
            <div class="relative text-center group">
                <div class="w-24 h-24 bg-white border-4 border-blue-50 shadow-xl rounded-3xl flex items-center justify-center mx-auto mb-8 transform group-hover:scale-110 group-hover:bg-blue-600 transition-all duration-500 relative z-10">
                    <i class="fas fa-search text-3xl text-blue-600 group-hover:text-white"></i>
                    <div class="absolute -top-4 -right-4 w-10 h-10 bg-blue-600 text-white font-black rounded-xl flex items-center justify-center shadow-lg">1</div>
                </div>
                <h4 class="text-xl font-bold text-gray-900 mb-3">Search Car</h4>
                <p class="text-gray-500 text-sm leading-relaxed px-6">Enter your pickup date and destination to see available rides across our fleet.</p>
            </div>

            <div class="relative text-center group">
                <div class="w-24 h-24 bg-white border-4 border-blue-50 shadow-xl rounded-3xl flex items-center justify-center mx-auto mb-8 transform group-hover:scale-110 group-hover:bg-blue-600 transition-all duration-500 relative z-10">
                    <i class="fas fa-car text-3xl text-blue-600 group-hover:text-white"></i>
                    <div class="absolute -top-4 -right-4 w-10 h-10 bg-blue-600 text-white font-black rounded-xl flex items-center justify-center shadow-lg">2</div>
                </div>
                <h4 class="text-xl font-bold text-gray-900 mb-3">Select Vehicle</h4>
                <p class="text-gray-500 text-sm leading-relaxed px-6">Choose between 5-seater premium or 7-seater spacious options based on your group size.</p>
            </div>

            <div class="relative text-center group">
                <div class="w-24 h-24 bg-white border-4 border-blue-50 shadow-xl rounded-3xl flex items-center justify-center mx-auto mb-8 transform group-hover:scale-110 group-hover:bg-blue-600 transition-all duration-500 relative z-10">
                    <i class="fas fa-check-double text-3xl text-blue-600 group-hover:text-white"></i>
                    <div class="absolute -top-4 -right-4 w-10 h-10 bg-blue-600 text-white font-black rounded-xl flex items-center justify-center shadow-lg">3</div>
                </div>
                <h4 class="text-xl font-bold text-gray-900 mb-3">Confirm Ride</h4>
                <p class="text-gray-500 text-sm leading-relaxed px-6">Provide your contact details and receive instant confirmation via SMS and WhatsApp.</p>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Section -->
<div class="relative py-24 bg-gray-900 overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        <img src="https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?q=80&w=2070&auto=format&fit=crop" class="w-full h-full object-cover grayscale" alt="Background">
    </div>
    <div class="absolute inset-0 bg-blue-900/80 backdrop-blur-[2px]"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-12 text-center">
            <div class="transform hover:scale-110 transition-transform">
                <div class="text-5xl md:text-6xl font-black text-white mb-2 tabular-nums">12k+</div>
                <div class="text-blue-300 font-bold uppercase tracking-[0.2em] text-[10px]">Happy Riders</div>
            </div>
            <div class="transform hover:scale-110 transition-transform">
                <div class="text-5xl md:text-6xl font-black text-white mb-2 tabular-nums">750+</div>
                <div class="text-blue-300 font-bold uppercase tracking-[0.2em] text-[10px]">Daily Trips</div>
            </div>
            <div class="transform hover:scale-110 transition-transform">
                <div class="text-5xl md:text-6xl font-black text-white mb-2 tabular-nums">85+</div>
                <div class="text-blue-300 font-bold uppercase tracking-[0.2em] text-[10px]">Cities Covered</div>
            </div>
            <div class="transform hover:scale-110 transition-transform">
                <div class="text-5xl md:text-6xl font-black text-white mb-2 tabular-nums">4.92</div>
                <div class="text-blue-300 font-bold uppercase tracking-[0.2em] text-[10px]">Avg User Rating</div>
            </div>
        </div>
    </div>
</div>

<!-- Testimonials -->
<div class="py-24 bg-white section-testimony relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-20">
            <h2 class="text-4xl font-extrabold text-gray-900 mb-4 tracking-tight">Voices of Our <span class="text-blue-600">Community</span></h2>
            <p class="text-gray-500 text-lg">Don't just take our word for it. Here's what our travelers have to say.</p>
        </div>

        <div class="flex md:grid md:grid-cols-3 gap-6 md:gap-10 overflow-x-auto md:overflow-visible pb-12 md:pb-0 snap-x snap-mandatory scroll-smooth hide-scrollbar px-4 -mx-4">
            <!-- Review 1 -->
            <div class="bg-gray-50 p-10 rounded-[3rem] border border-gray-100 hover:bg-white hover:shadow-2xl transition-all duration-500 group relative">
                <div class="absolute -top-5 left-10 w-12 h-12 bg-blue-600 text-white rounded-2xl flex items-center justify-center text-xl shadow-lg shadow-blue-200">
                    <i class="fas fa-quote-left"></i>
                </div>
                <div class="text-yellow-400 mb-6 flex gap-1">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <p class="text-gray-600 mb-10 text-lg leading-relaxed italic">"Booked a cab from Delhi to Agra. The car was spotless and the driver was exceptional. Transparent pricing with no hidden surprises."</p>
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center font-bold text-white shadow-md">AK</div>
                    <div>
                        <h4 class="font-bold text-gray-900">Ankit Kumar</h4>
                        <p class="text-[10px] text-blue-600 uppercase font-black tracking-widest">Verified Traveler</p>
                    </div>
                </div>
            </div>

            <!-- Review 2 -->
            <div class="flex-shrink-0 w-[85vw] md:w-auto snap-center bg-gray-50 p-8 md:p-10 rounded-[2.5rem] md:rounded-[3rem] border border-gray-100 hover:bg-white hover:shadow-2xl transition-all duration-500 group relative md:translate-y-6">
                <div class="absolute -top-5 left-10 w-12 h-12 bg-indigo-600 text-white rounded-2xl flex items-center justify-center text-xl shadow-lg shadow-indigo-200">
                    <i class="fas fa-quote-left"></i>
                </div>
                <div class="text-yellow-400 mb-6 flex gap-1">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <p class="text-gray-600 mb-10 text-lg leading-relaxed italic">"Excellent service for my business trip. The driver arrived early and knew the best routes. Definitely my go-to for intercity travel."</p>
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center font-bold text-white shadow-md">PS</div>
                    <div>
                        <h4 class="font-bold text-gray-900">Priya Sharma</h4>
                        <p class="text-[10px] text-indigo-600 uppercase font-black tracking-widest">Business Executive</p>
                    </div>
                </div>
            </div>

            <!-- Review 3 -->
            <div class="bg-gray-50 p-10 rounded-[3rem] border border-gray-100 hover:bg-white hover:shadow-2xl transition-all duration-500 group relative">
                <div class="absolute -top-5 left-10 w-12 h-12 bg-green-600 text-white rounded-2xl flex items-center justify-center text-xl shadow-lg shadow-green-200">
                    <i class="fas fa-quote-left"></i>
                </div>
                <div class="text-yellow-400 mb-6 flex gap-1">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                </div>
                <p class="text-gray-600 mb-10 text-lg leading-relaxed italic">"Used their 7-seater for a family trip. Plenty of space and very comfortable for the long drive. Very affordable compared to competitors."</p>
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-green-500 to-teal-600 flex items-center justify-center font-bold text-white shadow-md">RV</div>
                    <div>
                        <h4 class="font-bold text-gray-900">Rahul Verma</h4>
                        <p class="text-[10px] text-green-600 uppercase font-black tracking-widest">Family Trip</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FAQ Section -->
<div class="bg-gray-50 py-24 relative overflow-hidden">
    <div class="absolute top-1/2 left-0 -translate-y-1/2 -translate-x-1/2 w-96 h-96 bg-blue-100 rounded-full blur-[100px] opacity-20"></div>
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-extrabold text-gray-900 mb-4 tracking-tight">Common <span class="text-blue-600">Questions</span></h2>
            <p class="text-gray-500 text-lg">Quick answers to help you plan your journey better.</p>
        </div>

        <div class="space-y-4">
            <!-- FAQ 1 -->
            <div class="group bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden hover:border-blue-100 transition-all duration-300">
                <button class="w-full px-8 py-6 text-left flex justify-between items-center transition-colors" onclick="this.nextElementSibling.classList.toggle('hidden'); this.querySelector('span.icon-box').classList.toggle('bg-blue-600'); this.querySelector('span.icon-box').classList.toggle('text-white'); this.querySelector('i').classList.toggle('rotate-180')">
                    <span class="font-bold text-gray-900 text-lg group-hover:text-blue-600 transition-colors">How do I book a cab with Bholacabs?</span>
                    <span class="icon-box w-10 h-10 rounded-xl bg-gray-50 text-gray-400 flex items-center justify-center transition-all">
                        <i class="fas fa-chevron-down text-xs transition-transform duration-300"></i>
                    </span>
                </button>
                <div class="px-8 py-6 border-t border-gray-50 text-gray-600 leading-relaxed hidden bg-blue-50/30">
                    Booking is simple! Just use our quick search form at the top, select your vehicle, and fill in your details. You can also book via <a href="#" class="text-blue-600 font-bold hover:underline">WhatsApp</a> for instant assistance 24/7.
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="group bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden hover:border-blue-100 transition-all duration-300">
                <button class="w-full px-8 py-6 text-left flex justify-between items-center transition-colors" onclick="this.nextElementSibling.classList.toggle('hidden'); this.querySelector('span.icon-box').classList.toggle('bg-blue-600'); this.querySelector('span.icon-box').classList.toggle('text-white'); this.querySelector('i').classList.toggle('rotate-180')">
                    <span class="font-bold text-gray-900 text-lg group-hover:text-blue-600 transition-colors">Are there any hidden charges like toll or tax?</span>
                    <span class="icon-box w-10 h-10 rounded-xl bg-gray-50 text-gray-400 flex items-center justify-center transition-all">
                        <i class="fas fa-chevron-down text-xs transition-transform duration-300"></i>
                    </span>
                </button>
                <div class="px-8 py-6 border-t border-gray-50 text-gray-600 leading-relaxed hidden bg-blue-50/30">
                    We believe in 100% transparent billing. Our base price includes driver allowance and fuel. State taxes and tolls are extra as per actuals, but we can provide all-inclusive fixed quotes upon request.
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="group bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden hover:border-blue-100 transition-all duration-300">
                <button class="w-full px-8 py-6 text-left flex justify-between items-center transition-colors" onclick="this.nextElementSibling.classList.toggle('hidden'); this.querySelector('span.icon-box').classList.toggle('bg-blue-600'); this.querySelector('span.icon-box').classList.toggle('text-white'); this.querySelector('i').classList.toggle('rotate-180')">
                    <span class="font-bold text-gray-900 text-lg group-hover:text-blue-600 transition-colors">Can I cancel my booking if my plans change?</span>
                    <span class="icon-box w-10 h-10 rounded-xl bg-gray-50 text-gray-400 flex items-center justify-center transition-all">
                        <i class="fas fa-chevron-down text-xs transition-transform duration-300"></i>
                    </span>
                </button>
                <div class="px-8 py-6 border-t border-gray-50 text-gray-600 leading-relaxed hidden bg-blue-50/30">
                    Yes! We offer a flexible cancellation policy. You can cancel up to 24 hours before your journey for a full refund. For last-minute changes, please contact our support team.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="py-24 bg-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-br from-blue-700 to-indigo-900 rounded-[3rem] p-12 md:p-24 relative overflow-hidden shadow-2xl shadow-blue-900/40">
            <!-- Decorations -->
            <div class="absolute top-0 right-0 w-96 h-96 bg-white/10 rounded-full blur-3xl -mr-24 -mt-24"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-blue-400/20 rounded-full blur-2xl -ml-12 -mb-12 text-white"></div>
            
            <div class="relative z-10 text-center max-w-3xl mx-auto">
                <h2 class="text-4xl md:text-5xl font-black text-white mb-8 leading-tight">Ready to Experience <br> the Premium Way of Travel?</h2>
                <p class="text-blue-100 text-xl mb-12 opacity-90 leading-relaxed">Join over 10,000+ happy travelers who trust Bholacabs for their daily and outstation journeys. Book your seat today and travel in style.</p>
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <a href="{{ route('cars.index') }}" class="px-10 py-5 bg-white text-blue-700 font-black rounded-2xl shadow-xl hover:bg-blue-50 transition-all transform hover:-translate-y-1 hover:scale-105 active:scale-95">Book Your Ride Now</a>
                    <a href="{{ route('contact') }}" class="px-10 py-5 bg-blue-600/30 backdrop-blur-md border border-white/20 text-white font-black rounded-2xl hover:bg-white/10 transition-all">Contact Our Experts</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Floating WhatsApp Button -->
@if(isset($site_settings['social_whatsapp']) && $site_settings['social_whatsapp'] != '')
<div class="fixed bottom-8 right-8 z-[100] group">
    <div class="absolute inset-0 bg-green-500 rounded-full blur-lg opacity-40 group-hover:opacity-70 transition-opacity"></div>
    <a href="https://wa.me/{{ $site_settings['social_whatsapp'] }}" target="_blank" class="relative w-16 h-16 bg-green-500 text-white rounded-full flex items-center justify-center text-3xl shadow-2xl transform transition-all duration-500 group-hover:scale-110 group-hover:-rotate-12 border-4 border-white">
        <i class="fab fa-whatsapp"></i>
        <span class="absolute right-full mr-4 bg-white text-gray-800 px-4 py-2 rounded-xl text-sm font-bold shadow-xl opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">Chat with us!</span>
    </a>
</div>
@endif

@endsection
