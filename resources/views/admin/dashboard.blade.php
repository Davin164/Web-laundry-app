@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- Stat Cards Row 1 --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="stat-card" style="border-color:#2563eb">
            <div class="text-muted small mb-1">Total Booking</div>
            <div class="fs-2 fw-bold text-dark">{{ $stats['total_bookings'] }}</div>
            <div class="small text-primary mt-1"><i class="bi bi-calendar-check"></i> Semua waktu</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="border-color:#f59e0b">
            <div class="text-muted small mb-1">Menunggu Konfirmasi</div>
            <div class="fs-2 fw-bold text-dark">{{ $stats['pending'] }}</div>
            <div class="small text-warning mt-1"><i class="bi bi-clock"></i> Perlu aksi</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="border-color:#06b6d4">
            <div class="text-muted small mb-1">Sedang Diproses</div>
            <div class="fs-2 fw-bold text-dark">{{ $stats['processing'] }}</div>
            <div class="small text-info mt-1"><i class="bi bi-arrow-repeat"></i> Aktif</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="border-color:#10b981">
            <div class="text-muted small mb-1">Selesai</div>
            <div class="fs-2 fw-bold text-dark">{{ $stats['completed'] }}</div>
            <div class="small text-success mt-1"><i class="bi bi-check-circle"></i> Completed</div>
        </div>
    </div>
</div>

{{-- Stat Cards Row 2 --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card" style="border-color:#8b5cf6">
            <div class="text-muted small mb-1">Revenue Bulan Ini</div>
            <div class="fs-5 fw-bold text-dark">
                Rp {{ number_format($stats['revenue_this_month'], 0, ',', '.') }}
            </div>
            <div class="small mt-1" style="color:#8b5cf6"><i class="bi bi-cash-stack"></i> {{ now()->isoFormat('MMMM Y') }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="border-color:#f97316">
            <div class="text-muted small mb-1">Booking Hari Ini</div>
            <div class="fs-2 fw-bold text-dark">{{ $stats['bookings_today'] }}</div>
            <div class="small mt-1" style="color:#f97316"><i class="bi bi-calendar-day"></i> Hari ini</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="border-color:#64748b">
            <div class="text-muted small mb-1">Total Users</div>
            <div class="fs-2 fw-bold text-dark">{{ $stats['total_users'] }}</div>
            <div class="small text-secondary mt-1"><i class="bi bi-people"></i> Terdaftar</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="border-color:#ef4444">
            <div class="text-muted small mb-1">Dibatalkan</div>
            <div class="fs-2 fw-bold text-dark">{{ $stats['cancelled'] }}</div>
            <div class="small text-danger mt-1"><i class="bi bi-x-circle"></i> Cancelled</div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Tabel Booking Terbaru --}}
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h6 class="mb-0 fw-semibold">Booking Terbaru</h6>
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-primary">
                    Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Kode</th>
                                <th>User</th>
                                <th>Paket</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentBookings as $b)
                            <tr>
                                <td class="ps-3">
                                    <a href="{{ route('admin.bookings.show', $b) }}"
                                       class="fw-semibold text-decoration-none text-primary small">
                                        {{ $b->booking_code }}
                                    </a>
                                </td>
                                <td class="small">{{ $b->user->name }}</td>
                                <td class="small">{{ $b->package->name }}</td>
                                <td class="small">Rp {{ number_format($b->total_price, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge bg-{{ $b->getStatusColor() }} small">
                                        {{ $b->getStatusLabel() }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada booking
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Rekap Status --}}
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-semibold">Rekap per Status</h6>
            </div>
            <div class="card-body">
                @foreach(\App\Models\Booking::$statusLabels as $key => $val)
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-{{ $val['color'] }} small">{{ $val['label'] }}</span>
                    <span class="fw-bold small">{{ $bookingsByStatus[$key] ?? 0 }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-semibold">Total Revenue</h6>
            </div>
            <div class="card-body">
                <div class="fs-4 fw-bold text-success">
                    Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}
                </div>
                <div class="text-muted small mt-1">
                    Dari <strong>{{ $stats['completed'] }}</strong> booking selesai
                </div>
                <hr class="my-2">
                <div class="small text-muted">Paket Aktif</div>
                <div class="fs-5 fw-bold">{{ $stats['total_packages'] }} paket</div>
            </div>
        </div>
    </div>
</div>

@endsection
