@extends('admin.layouts.app')
@section('title', 'System Overview Analytics')

@section('content')
<div class="space-y-8 animate__animated animate__fadeIn">
    <!-- Header with Breadcrumbs & Date -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-gray-900 tracking-tight">System Overview</h1>
            <p class="text-gray-500 font-medium">Welcome back, Admin. Here's what's happening today.</p>
        </div>
        <div class="flex items-center gap-3 bg-white px-4 py-2 rounded-2xl shadow-sm border border-gray-100">
            <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center">
                <i class="fas fa-calendar-day"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Today's Date</p>
                <p class="text-sm font-black text-gray-800">{{ date('D, M d Y') }}</p>
            </div>
        </div>
    </div>

    <!-- Stat Cards Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Revenue -->
        <div class="bg-gradient-to-br from-indigo-600 to-blue-700 p-6 rounded-3xl shadow-xl shadow-blue-500/20 text-white relative overflow-hidden group hover:scale-[1.02] transition-transform duration-300">
            <div class="absolute -right-4 -bottom-4 opacity-10 group-hover:scale-125 transition-transform duration-700">
                <i class="fas fa-wallet text-9xl"></i>
            </div>
            <div class="relative z-10">
                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center mb-4 text-xl">
                    <i class="fas fa-indian-rupee-sign"></i>
                </div>
                <p class="text-blue-100 font-bold text-sm uppercase tracking-widest mb-1 opacity-80">Total Revenue</p>
                <h3 class="text-3xl font-black tracking-tighter">₹{{ number_format($revenue, 2) }}</h3>
                <div class="mt-4 flex items-center gap-2 text-xs font-bold bg-white/10 w-max px-3 py-1 rounded-full border border-white/10">
                    <i class="fas fa-arrow-up"></i> +12.5% Growth
                </div>
            </div>
        </div>

        <!-- Total Bookings -->
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex flex-col justify-between hover:shadow-xl transition-all duration-300 group hover:scale-[1.02]">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-xl group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                    <i class="fas fa-calendar-check text-2xl"></i>
                </div>
                <span class="text-emerald-500 font-black text-xs uppercase tracking-widest">+{{ rand(5, 15) }} new</span>
            </div>
            <div>
                <p class="text-gray-400 font-bold text-xs uppercase tracking-widest mb-1">Total Bookings</p>
                <h3 class="text-3xl font-black text-gray-900 tracking-tighter">{{ $totalBookings }}</h3>
            </div>
        </div>

        <!-- Fleet Count -->
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex flex-col justify-between hover:shadow-xl transition-all duration-300 group hover:scale-[1.02]">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-xl group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                    <i class="fas fa-taxi"></i>
                </div>
                <span class="text-blue-500 font-black text-xs uppercase tracking-widest">Active</span>
            </div>
            <div>
                <p class="text-gray-400 font-bold text-xs uppercase tracking-widest mb-1">Total Fleet</p>
                <h3 class="text-3xl font-black text-gray-900 tracking-tighter">{{ $totalCars }} <span class="text-lg font-medium text-gray-400">Cars</span></h3>
            </div>
        </div>

        <!-- System Uptime -->
        <div class="bg-gray-900 p-6 rounded-3xl shadow-2xl flex flex-col justify-between relative overflow-hidden group hover:scale-[1.02] transition-transform duration-300">
            <div class="absolute inset-0 bg-blue-600/5 group-hover:bg-blue-600/10 transition-colors"></div>
            <div class="relative z-10 flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-white/10 text-white rounded-2xl flex items-center justify-center text-xl font-bold">
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                    </span>
                </div>
                <span class="text-green-400 font-black text-[10px] uppercase tracking-[0.2em] animate-pulse">Live Tracking</span>
            </div>
            <div class="relative z-10">
                <p class="text-gray-500 font-bold text-xs uppercase tracking-widest mb-1">Server Status</p>
                <h3 class="text-2xl font-black text-white tracking-tight">Optimal</h3>
            </div>
        </div>
    </div>

    <!-- Analytics Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Line Chart -->
        <div class="lg:col-span-2 bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h3 class="text-xl font-black text-gray-900 tracking-tight">Performance Analytics</h3>
                    <p class="text-sm text-gray-500 font-medium">Revenue vs Bookings month-over-month</p>
                </div>
                <select class="bg-gray-50 border-none text-sm font-bold text-gray-600 rounded-xl px-4 py-2 ring-1 ring-gray-100 focus:ring-blue-500 outline-none">
                    <option>Year 2026</option>
                    <option disabled>Year 2025</option>
                </select>
            </div>
            <div class="h-[350px] w-full">
                <canvas id="performanceChart"></canvas>
            </div>
        </div>

        <!-- Distribution Chart & Quick Actions -->
        <div class="space-y-8">
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100 flex flex-col items-center">
                <h3 class="text-lg font-black text-gray-900 tracking-tight w-full mb-6">Fleet Distribution</h3>
                <div class="w-full relative py-4">
                    <canvas id="distributionChart"></canvas>
                </div>
                <div class="mt-8 grid grid-cols-2 gap-4 w-full">
                    @foreach($carStats as $type => $count)
                    <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100 text-center group hover:bg-white hover:shadow-md transition-all duration-300">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widests mb-1 group-hover:text-blue-500 transition-colors">{{ $type }}</p>
                        <p class="text-xl font-black text-gray-900">{{ $count }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Quick Action Palette -->
            <div class="bg-indigo-600 p-8 rounded-[2.5rem] shadow-xl text-white relative overflow-hidden">
                <div class="relative z-10">
                    <h3 class="text-lg font-black mb-6 tracking-tight">Quick Actions</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <a href="{{ route('admin.cars.create') }}" class="flex flex-col items-center justify-center p-4 bg-white/10 hover:bg-white/20 rounded-2xl transition-all group backdrop-blur-sm border border-white/5">
                            <i class="fas fa-plus-circle text-xl mb-2 group-hover:scale-110 transition-transform"></i>
                            <span class="text-xs font-bold uppercase tracking-widest">New Car</span>
                        </a>
                        <a href="{{ route('admin.bookings.index') }}" class="flex flex-col items-center justify-center p-4 bg-white/10 hover:bg-white/20 rounded-2xl transition-all group backdrop-blur-sm border border-white/5">
                            <i class="fas fa-list text-xl mb-2 group-hover:scale-110 transition-transform"></i>
                            <span class="text-xs font-bold uppercase tracking-widest">Manage</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Bookings Enhanced -->
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-8 border-b border-gray-50 bg-gray-50/30 flex items-center justify-between">
            <div>
                <h3 class="text-xl font-black text-gray-900 tracking-tight">Recent Activity</h3>
                <p class="text-sm text-gray-400 font-medium mt-1">Latest incoming booking requests</p>
            </div>
            <a href="{{ route('admin.bookings.index') }}" class="bg-white px-5 py-2.5 rounded-xl border border-gray-200 text-blue-600 font-bold text-sm shadow-sm hover:shadow-md transition-all active:scale-95 group">
                View History <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
            </a>
        </div>
        
        <div x-data="{ activeRow: null }" class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50/50 text-gray-400 text-[10px] uppercase font-black tracking-[0.2em]">
                    <tr>
                        <th class="py-5 px-8">Passenger</th>
                        <th class="py-5 px-8">Trip Journey</th>
                        <th class="py-5 px-8">Vehicle Alloted</th>
                        <th class="py-5 px-8">Status</th>
                        <th class="py-5 px-8 text-right">Fare</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @forelse($recentBookings as $booking)
                    <tr 
                        @mouseenter="activeRow = {{ $booking->id }}" 
                        @mouseleave="activeRow = null"
                        class="hover:bg-indigo-50/30 transition-all duration-300"
                        :class="activeRow === {{ $booking->id }} ? 'translate-x-1' : ''"
                    >
                        <td class="py-6 px-8">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-100 to-blue-100 flex items-center justify-center font-bold text-indigo-700 shadow-inner">
                                    {{ substr($booking->customer_name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-black text-gray-900">{{ $booking->customer_name }}</p>
                                    <p class="text-xs text-gray-400 font-medium">{{ $booking->customer_phone }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-6 px-8">
                            <div class="flex items-center gap-2 mb-1">
                                <div class="w-1.5 h-1.5 rounded-full bg-blue-500"></div>
                                <span class="text-xs font-bold text-gray-800">{{ $booking->pickup_location }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-1.5 h-1.5 rounded-full bg-emerald-500"></div>
                                <span class="text-xs font-bold text-gray-400">{{ $booking->drop_location }}</span>
                            </div>
                        </td>
                        <td class="py-6 px-8">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-gray-50 rounded-xl border border-gray-100 text-gray-400">
                                    <i class="fas fa-car-side"></i>
                                </div>
                                <span class="font-bold text-gray-700">{{ $booking->car->name ?? 'None' }}</span>
                            </div>
                        </td>
                        <td class="py-6 px-8">
                            @if($booking->status === 'pending')
                                <span class="px-4 py-1.5 bg-amber-50 text-amber-600 border border-amber-100 font-black rounded-full text-[10px] uppercase tracking-wider">Review Required</span>
                            @elseif($booking->status === 'confirmed')
                                <span class="px-4 py-1.5 bg-blue-50 text-blue-600 border border-blue-100 font-black rounded-full text-[10px] uppercase tracking-wider">Scheduled</span>
                            @else
                                <span class="px-4 py-1.5 bg-emerald-50 text-emerald-600 border border-emerald-100 font-black rounded-full text-[10px] uppercase tracking-wider">Completed</span>
                            @endif
                        </td>
                        <td class="py-6 px-8 text-right">
                            <p class="text-lg font-black text-gray-900 leading-none">₹{{ number_format($booking->total_price, 0) }}</p>
                            <p class="text-[10px] text-gray-400 font-bold mt-1 uppercase">One Way</p>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-20 text-center">
                            <div class="flex flex-col items-center opacity-20">
                                <i class="fas fa-ghost text-6xl mb-4"></i>
                                <p class="text-xl font-black">No Recent Activity Found</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Performance Chart (REVENUE vs BOOKINGS)
    const ctxPerf = document.getElementById('performanceChart').getContext('2d');
    
    // Create soft gradient
    const gradient = ctxPerf.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(59, 130, 246, 0.2)');
    gradient.addColorStop(1, 'rgba(59, 130, 246, 0)');

    new Chart(ctxPerf, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartData['labels']) !!},
            datasets: [
                {
                    label: 'Revenue (₹)',
                    data: {!! json_encode($chartData['revenue']) !!},
                    borderColor: '#2563eb',
                    borderWidth: 4,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#2563eb',
                    pointBorderWidth: 3,
                    pointRadius: 6,
                    pointHoverRadius: 9,
                    tension: 0.4,
                    fill: true,
                    backgroundColor: gradient,
                    yAxisID: 'y',
                },
                {
                    label: 'Bookings',
                    data: {!! json_encode($chartData['bookings']) !!},
                    borderColor: '#10b981',
                    borderWidth: 2,
                    borderDash: [5, 5],
                    pointRadius: 0,
                    tension: 0.4,
                    fill: false,
                    yAxisID: 'y1',
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { intersect: false, mode: 'index' },
            scales: {
                x: { grid: { display: false }, ticks: { font: { weight: '700' }, color: '#94a3b8' } },
                y: { 
                    grid: { color: '#f1f5f9' }, 
                    ticks: { callback: v => '₹' + v/1000 + 'k', font: { weight: '600' }, color: '#94a3b8' } 
                },
                y1: { 
                    position: 'right', 
                    grid: { display: false }, 
                    ticks: { font: { weight: '600' }, color: '#10b981' } 
                }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b',
                    padding: 15,
                    titleFont: { size: 14, weight: 'bold' },
                    bodyFont: { size: 13 },
                    cornerRadius: 15,
                    displayColors: true
                }
            }
        }
    });

    // 2. Distribution Chart (VEHICLE TYPES)
    const ctxDist = document.getElementById('distributionChart').getContext('2d');
    new Chart(ctxDist, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(array_keys($carStats)) !!},
            datasets: [{
                data: {!! json_encode(array_values($carStats)) !!},
                backgroundColor: ['#4f46e5', '#3b82f6', '#10b981', '#f59e0b', '#ef4444'],
                borderWidth: 0,
                hoverOffset: 20
            }]
        },
        options: {
            cutout: '75%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    padding: 10,
                    cornerRadius: 12
                }
            }
        }
    });
});
</script>

@endsection
