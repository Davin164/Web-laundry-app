<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Booking, Package, User, TrackingHistory};

class DashboardController extends Controller {
    public function index() {
    // 1. Ambil data revenue asli (total semua booking yang tidak dibatalkan)
    $totalRevenue = Booking::whereNotIn('status', ['cancelled'])->sum('total_price');

    // 2. Revenue bulan ini
    $revenueThisMonth = Booking::whereNotIn('status', ['cancelled'])
        ->whereMonth('created_at', now()->month)
        ->sum('total_price');

    $stats = [
        'total_bookings'     => Booking::count(),
        'pending'            => Booking::where('status', 'pending')->count(),
        'processing'         => Booking::whereIn('status', ['confirmed','picked_up','processing','washing','drying','ironing'])->count(),
        'completed'          => Booking::where('status', 'completed')->count(),
        'cancelled'          => Booking::where('status', 'cancelled')->count(),
        'total_revenue'      => $totalRevenue,
        'revenue_this_month' => $revenueThisMonth,
        'total_users'        => User::where('role', 'user')->count(),
        'total_packages'     => Package::where('is_active', true)->count(),
        'bookings_today'     => Booking::whereDate('created_at', today())->count(),
    ];

    $recentBookings = Booking::with(['user', 'package'])->latest()->limit(8)->get();

    $bookingsByStatus = Booking::selectRaw('status, count(*) as total')
        ->groupBy('status')->pluck('total', 'status');

    // 3. Data Grafik Penjualan Real (SQLite format)
    $monthlyRevenue = Booking::whereNotIn('status', ['cancelled'])
        ->selectRaw('strftime("%m", created_at) as month, SUM(total_price) as total')
        ->whereYear('created_at', now()->year)
        ->groupBy('month')
        ->orderBy('month')
        ->get()
        ->pluck('total', 'month');

    // Pastikan semua bulan (1-12) ada nilainya, jika kosong isi 0
    $chartData = collect(range(1, 12))->mapWithKeys(function ($month) use ($monthlyRevenue) {
        $monthKey = str_pad($month, 2, '0', STR_PAD_LEFT);
        return [date('F', mktime(0, 0, 0, $month, 1)) => $monthlyRevenue->get($monthKey) ?? 0];
    });

    return view('admin.dashboard', compact('stats', 'recentBookings', 'bookingsByStatus', 'chartData'));
}
}
