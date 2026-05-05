@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Overview')

@section('content')

{{-- 1. Row Statistik Utama --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card" style="border-left: 4px solid #2563eb; background: #fff; padding: 1.2rem; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
            <div class="text-muted small mb-1">Total Booking</div>
            <div class="fs-3 fw-bold text-dark">{{ $stats['total_bookings'] }}</div>
            <div class="small text-primary mt-1"><i class="bi bi-calendar-check"></i> Semua waktu</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="border-left: 4px solid #f59e0b; background: #fff; padding: 1.2rem; border-radius: 12px;">
            <div class="text-muted small mb-1">Pending</div>
            <div class="fs-3 fw-bold text-dark">{{ $stats['pending'] }}</div>
            <div class="small text-warning mt-1"><i class="bi bi-clock"></i> Perlu aksi</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="border-left: 4px solid #06b6d4; background: #fff; padding: 1.2rem; border-radius: 12px;">
            <div class="text-muted small mb-1">Proses</div>
            <div class="fs-3 fw-bold text-dark">{{ $stats['processing'] }}</div>
            <div class="small text-info mt-1"><i class="bi bi-arrow-repeat"></i> Aktif</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="border-left: 4px solid #10b981; background: #fff; padding: 1.2rem; border-radius: 12px;">
            <div class="text-muted small mb-1">Selesai</div>
            <div class="fs-3 fw-bold text-dark">{{ $stats['completed'] }}</div>
            <div class="small text-success mt-1"><i class="bi bi-check-circle"></i> Berhasil</div>
        </div>
    </div>
</div>

{{-- 2. Row Revenue --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 15px; background: linear-gradient(135deg, #8b5cf6, #3b82f6); color: white;">
            <div class="small opacity-75 mb-1">Revenue Bulan Ini</div>
            <div class="fs-1 fw-bold">Rp {{ number_format($stats['revenue_this_month'], 0, ',', '.') }}</div>
            <div class="small mt-2"><i class="bi bi-graph-up"></i> Terhitung pada {{ now()->isoFormat('MMMM Y') }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 15px; background: #fff;">
            <div class="text-muted small mb-1">Total Pelanggan</div>
            <div class="fs-3 fw-bold text-dark">{{ $stats['total_users'] }}</div>
            <div class="small text-secondary mt-1"><i class="bi bi-people"></i> User terdaftar</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 15px; background: #fff;">
            <div class="text-muted small mb-1">Booking Hari Ini</div>
            <div class="fs-3 fw-bold text-dark">{{ $stats['bookings_today'] }}</div>
            <div class="small mt-1" style="color: #f97316"><i class="bi bi-sun"></i> Hari ini</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    {{-- Tabel Booking Terbaru --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-3" style="border-radius: 15px;">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Booking Terbaru</h6>
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-link text-decoration-none p-0">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr style="font-size: 0.75rem;">
                            <th class="ps-3 border-0">KODE</th>
                            <th class="border-0">USER</th>
                            <th class="border-0">TOTAL</th>
                            <th class="border-0">STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentBookings as $b)
                        <tr>
                            <td class="ps-3 small fw-bold text-primary">{{ $b->booking_code }}</td>
                            <td class="small">{{ $b->user->name }}</td>
                            <td class="small text-dark fw-medium">Rp {{ number_format($b->total_price, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-{{ $b->getStatusColor() }} text-capitalize" style="font-size: 0.65rem;">
                                    {{ $b->getStatusLabel() }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- GRAFIK PENJUALAN (YANG SEMPAT HILANG) --}}
        <div class="card border-0 shadow-sm p-4" style="border-radius: 15px; background: #fff;">
            <h6 class="fw-bold mb-4">Grafik Penjualan Bulanan</h6>
            <div style="height: 300px;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Chart Persentase Status --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 15px; background: #fff;">
            <h6 class="fw-bold mb-4 text-center">Persentase Status</h6>
            <div style="height: 300px;">
                <canvas id="statusChart"></canvas>
            </div>
            <div class="mt-4">
                <hr class="opacity-10">
                <div class="text-muted small">Total Keseluruhan</div>
                <div class="fs-4 fw-bold text-success">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Scripts Chart.js --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    // 1. Line Chart Penjualan
    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode($chartData->keys()) !!},
            datasets: [{
                label: 'Revenue',
                data: {!! json_encode($chartData->values()) !!},
                borderColor: '#8b5cf6',
                backgroundColor: 'rgba(139, 92, 246, 0.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
                x: { grid: { display: false } }
            }
        }
    });

    // 2. Doughnut Chart Status
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Proses', 'Selesai', 'Batal'],
            datasets: [{
                data: [
                    {{ $stats['pending'] }},
                    {{ $stats['processing'] }},
                    {{ $stats['completed'] }},
                    {{ $stats['cancelled'] }}
                ],
                backgroundColor: ['#f59e0b', '#2563eb', '#10b981', '#ef4444'],
                borderWidth: 0,
                hoverOffset: 15
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '75%',
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 10, padding: 20, font: { size: 11 } } }
            }
        }
    });
});
</script>
@endsection
