<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Bholacabs</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Outfit', sans-serif; }
        
        .sidebar-item-active {
            background: linear-gradient(to right, #2563eb, #4f46e5);
            box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.4);
            transform: scale(1.02);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>
<body class="bg-indigo-50/30 text-gray-800 flex h-screen overflow-hidden custom-scrollbar">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-white flex flex-col shadow-2xl transition-all duration-300 z-50">
        <div class="h-16 flex items-center px-6 bg-gray-950 shadow-md">
            <a href="{{ route('admin.dashboard') }}" class="text-2xl font-bold tracking-tight text-blue-500 flex items-center gap-2">
                <i class="fas fa-taxi"></i> Bholacabs
            </a>
        </div>
        
        <div class="flex-1 overflow-y-auto mt-6">
            <nav class="px-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'sidebar-item-active' : 'hover:bg-gray-800' }} flex items-center gap-3 px-4 py-3 rounded-lg font-medium transition-all group overflow-hidden relative">
                    <i class="fas fa-chart-pie w-5 group-hover:-translate-y-1 transition-transform"></i> Dashboard
                </a>
                
                <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-widest mt-8 mb-3">Core Fleet Management</p>
                
                <a href="{{ route('admin.cars.index') }}" class="{{ request()->routeIs('admin.cars.*') ? 'sidebar-item-active' : 'hover:bg-gray-800' }} flex items-center gap-3 px-4 py-3 rounded-lg font-medium transition-all group">
                    <i class="fas fa-car w-5 group-hover:scale-110 transition-transform"></i> Car Fleet
                </a>
                
                <a href="{{ route('admin.bookings.index') }}" class="{{ request()->routeIs('admin.bookings.*') ? 'sidebar-item-active' : 'hover:bg-gray-800' }} flex items-center gap-3 px-4 py-3 rounded-lg font-medium transition-all group">
                    <i class="fas fa-calendar-check w-5 group-hover:rotate-12 transition-transform"></i> Bookings
                </a>
                
                <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-widest mt-8 mb-3">System Control</p>
                
                <a href="{{ route('admin.settings.index') }}" class="{{ request()->routeIs('admin.settings.*') ? 'sidebar-item-active' : 'hover:bg-gray-800' }} flex items-center gap-3 px-4 py-3 rounded-lg font-medium transition-all group">
                    <i class="fas fa-sliders w-5 group-hover:rotate-90 transition-transform"></i> App Settings
                </a>

                <a href="{{ route('home') }}" target="_blank" class="hover:bg-gray-800 flex items-center gap-3 px-4 py-3 rounded-lg font-medium transition-all text-gray-300 mt-2">
                    <i class="fas fa-external-link-alt w-5"></i> View Live Site
                </a>
            </nav>
        </div>
        
        <div class="p-4 bg-gray-950 mt-auto">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center font-bold shadow-lg">AD</div>
                <div>
                    <p class="text-sm font-bold">Admin User</p>
                    <p class="text-xs text-gray-400">admin@bholacabs.com</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Wrapper -->
    <div class="flex-1 flex flex-col h-screen relative">
        <!-- Top Navbar -->
        <header class="h-16 bg-white shadow-sm flex items-center justify-between px-8 z-40">
            <h2 class="text-xl font-bold text-gray-800">@yield('title', 'Admin Dashboard')</h2>
            
            <div class="flex items-center gap-6">
                <button id="notification-btn" class="text-gray-400 hover:text-blue-600 transition relative group">
                    <i class="fas fa-bell text-xl group-hover:animate-bounce"></i>
                    <span id="unread-badge" class="hidden absolute -top-2 -right-2 bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full border-2 border-white transition-transform duration-300">0</span>
                </button>
            </div>
        </header>

        <!-- Content Area -->
        <main class="flex-1 overflow-y-auto bg-gray-50/50 p-8">
            @if(session('success'))
            <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg shadow-sm flex items-center gap-3">
                <i class="fas fa-check-circle text-green-500 text-xl"></i>
                <p class="text-green-700 font-semibold">{{ session('success') }}</p>
            </div>
            @endif
            
            @if(session('error'))
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg shadow-sm flex items-center gap-3">
                <i class="fas fa-exclamation-circle text-red-500 text-xl"></i>
                <p class="text-red-700 font-semibold">{{ session('error') }}</p>
            </div>
            @endif

            <div class="max-w-7xl mx-auto pb-10">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Notification Logic -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let lastUnreadCount = 0;
            let isInitialLoad = true;
            const badge = document.getElementById('unread-badge');
            const notifBtn = document.getElementById('notification-btn');

            // 100% Reliable Built-In Browser Audio Chime (No external MP3 files needed)
            function playNotificationSound() {
                try {
                    const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                    const oscillator = audioCtx.createOscillator();
                    const gainNode = audioCtx.createGain();

                    oscillator.type = 'sine'; // Smooth bell tone
                    oscillator.frequency.setValueAtTime(880, audioCtx.currentTime); // High pitch start (A5)
                    oscillator.frequency.exponentialRampToValueAtTime(440, audioCtx.currentTime + 0.5); // Drop pitch

                    gainNode.gain.setValueAtTime(0, audioCtx.currentTime);
                    gainNode.gain.linearRampToValueAtTime(1, audioCtx.currentTime + 0.05); // Quick attack
                    gainNode.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 1.5); // Slow fade out

                    oscillator.connect(gainNode);
                    gainNode.connect(audioCtx.destination);

                    oscillator.start(audioCtx.currentTime);
                    oscillator.stop(audioCtx.currentTime + 1.5);
                } catch(e) {
                    console.log("Audio API failed or blocked: ", e);
                }
            }

            function checkNotifications() {
                fetch('{{ route('admin.notifications.unreadCount') }}')
                    .then(r => r.json())
                    .then(data => {
                        let currentCount = data.count;
                        
                        if (currentCount > 0) {
                            badge.textContent = currentCount;
                            badge.classList.remove('hidden');
                            
                            // If it's a NEW booking (count increased) and it's NOT the first time the page loaded
                            if (!isInitialLoad && currentCount > lastUnreadCount) {
                                badge.classList.add('scale-125');
                                setTimeout(() => badge.classList.remove('scale-125'), 400);
                                playNotificationSound();
                            }
                        } else {
                            badge.classList.add('hidden');
                        }
                        
                        lastUnreadCount = currentCount;
                        isInitialLoad = false;
                    })
                    .catch(e => console.error(e));
            }

            // Check immediately on load, then every 5 seconds for quicker response
            checkNotifications();
            setInterval(checkNotifications, 5000);

            // Mark as read when clicking the bell
            notifBtn.addEventListener('click', function() {
                if (lastUnreadCount > 0) {
                    fetch('{{ route('admin.notifications.markRead') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(() => {
                        badge.classList.add('hidden');
                        lastUnreadCount = 0;
                        window.location.href = "{{ route('admin.bookings.index') }}";
                    });
                } else {
                    window.location.href = "{{ route('admin.bookings.index') }}";
                }
            });
            
            // Unlock AudioContext by forcing a silent play on first ANY click on dashboard (fixes Safari/Chrome strict autoplay policy)
            document.body.addEventListener('click', function unlockAudio() {
                const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                audioCtx.resume();
                document.body.removeEventListener('click', unlockAudio);
            }, { once: true });
        });
    </script>
</body>
</html>
