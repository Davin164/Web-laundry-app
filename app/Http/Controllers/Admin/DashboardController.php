<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Booking, Package, User, TrackingHistory};

class DashboardController extends Controller {
    public function index() {
        $stats = [
            'total_bookings'    => Booking::count(),
            'pending'           => Booking::where('status', 'pending')->count(),
            'processing'        => Booking::whereIn('status', ['confirmed','picked_up','processing','washing','drying','ironing'])->count(),
            'completed'         => Booking::where('status', 'completed')->count(),
            'cancelled'         => Booking::where('status', 'cancelled')->count(),
            'total_revenue'     => Booking::where('status', 'completed')->sum('total_price'),
            'revenue_this_month'=> Booking::where('status', 'completed')->whereMonth('created_at', now()->month)->sum('total_price'),
            'total_users'       => User::where('role', 'user')->count(),
            'total_packages'    => Package::where('is_active', true)->count(),
            'bookings_today'    => Booking::whereDate('created_at', today())->count(),
        ];

        $recentBookings = Booking::with(['user', 'package'])
            ->latest()->limit(8)->get();

        $bookingsByStatus = Booking::selectRaw('status, count(*) as total')
            ->groupBy('status')->pluck('total', 'status');

        $monthlyRevenue = Booking::where('status', 'completed')
            ->selectRaw('strftime("%m", created_at) as month, SUM(total_price) as total')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        return view('admin.dashboard', compact('stats', 'recentBookings', 'bookingsByStatus', 'monthlyRevenue'));
    }
}
