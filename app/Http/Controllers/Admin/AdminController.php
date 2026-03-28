<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Car;

class AdminController extends Controller
{
    public function index()
    {
        $totalBookings = Booking::count();
        $totalCars = Car::count();
        $recentBookings = Booking::with('car')->latest()->take(5)->get();
        $revenue = Booking::sum('total_price');

        // Analytics Data for Charts (SQLite Compatible)
        $isSqlite = config('database.default') === 'sqlite';
        $monthFunc = $isSqlite ? "strftime('%m', created_at)" : "MONTH(created_at)";
        $yearFunc = $isSqlite ? "strftime('%Y', created_at)" : "YEAR(created_at)";
        $currentYear = date('Y');

        $monthlyBookings = Booking::selectRaw("$monthFunc as month, COUNT(*) as count")
            ->whereRaw("$yearFunc = ?", [$currentYear])
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('count', 'month')
            ->toArray();

        $monthlyRevenue = Booking::selectRaw("$monthFunc as month, SUM(total_price) as total")
            ->whereRaw("$yearFunc = ?", [$currentYear])
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('total', 'month')
            ->toArray();

        // Standardize keys (remove leading zeros from SQLite strftime results like '01', '02')
        $formattedBookings = [];
        $formattedRevenue = [];
        foreach($monthlyBookings as $m => $v) $formattedBookings[(int)$m] = $v;
        foreach($monthlyRevenue as $m => $v) $formattedRevenue[(int)$m] = $v;

        // Fill missing months with 0
        $chartData = [
            'bookings' => array_values(array_replace(array_fill(1, 12, 0), $formattedBookings)),
            'revenue' => array_values(array_replace(array_fill(1, 12, 0), $formattedRevenue)),
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']
        ];

        // Car Distribution
        $carStats = Car::selectRaw('type, COUNT(*) as count')
            ->groupBy('type')
            ->get()
            ->pluck('count', 'type')
            ->toArray();

        return view('admin.dashboard', compact(
            'totalBookings', 
            'totalCars', 
            'recentBookings', 
            'revenue', 
            'chartData',
            'carStats'
        ));
    }

    public function unreadCount()
    {
        $count = Booking::where('is_read_by_admin', false)->count();
        return response()->json(['count' => $count]);
    }

    public function markAllRead()
    {
        Booking::where('is_read_by_admin', false)->update(['is_read_by_admin' => true]);
        return response()->json(['success' => true]);
    }
}
