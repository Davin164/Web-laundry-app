@extends('layouts.user')

@section('title', 'Pesanan Saya — Reng Laundry')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-white mb-0">Pesanan Saya</h4>
    <a href="{{ route('user.bookings.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-lg me-1"></i> Booking Baru
    </a>
</div>

<div class="row g-3">
    @forelse($bookings as $b)
    <div class="col-12 col-md-6 col-lg-4">
        {{-- Card Dark sesuai gambar ke-2 --}}
        <div class="card border-0 shadow-sm p-4 h-100" style="background: #1e293b; border-radius: 20px;">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <span class="fw-bold text-white fs-5" style="letter-spacing: 0.5px;">
                    {{ $b->booking_code }}
                </span>
                <span class="badge rounded-pill bg-{{ $b->getStatusColor() }} px-3 py-2" style="font-size: 0.65rem;">
                    {{ $b->getStatusLabel() }}
                </span>
            </div>

            <div class="mb-4">
                <div class="text-white-50 small mb-1">{{ $b->package->name }}</div>
                <div class="fs-4 fw-bold text-white">Rp {{ number_format($b->total_price, 0, ',', '.') }}</div>
            </div>

            <div class="mb-4 border-top border-secondary pt-3">
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-white-50 small">Booking:</span>
                    <span class="text-white small fw-medium">{{ \Carbon\Carbon::parse($b->created_at)->isoFormat('DD MMM YYYY') }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-white-50 small">Est. Selesai:</span>
                    <span class="text-white small fw-medium">{{ \Carbon\Carbon::parse($b->estimated_finish_at)->isoFormat('DD MMM YYYY') }}</span>
                </div>
            </div>

            <div class="d-grid gap-2">
                <a href="{{ route('user.tracking.index', ['code' => $b->booking_code]) }}" class="btn btn-outline-primary py-2 d-flex align-items-center justify-content-center" style="border-radius: 12px; font-weight: 500;">
                    <i class="bi bi-geo-alt me-2"></i> Lihat Tracking
                </a>
                <a href="{{ route('user.bookings.show', $b) }}" class="btn btn-link text-white-50 text-decoration-none small text-center">
                    Detail Pesanan
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5">
        <div class="card border-0 p-5" style="background: #1e293b; border-radius: 20px;">
            <i class="bi bi-inbox fs-1 text-white-50 mb-3"></i>
            <p class="text-white-50">Belum ada riwayat pesanan yang bisa ditampilkan.</p>
        </div>
    </div>
    @endforelse
</div>
@endsection
