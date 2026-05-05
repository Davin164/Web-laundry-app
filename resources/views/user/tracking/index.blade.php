@extends('layouts.user')
@section('title', 'Tracking Pesanan')

@section('content')
<h5 class="fw-bold mb-3">Tracking Pesanan</h5>

{{-- Cek by kode --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h6 class="fw-semibold mb-3"><i class="bi bi-search"></i> Cek Status by Kode Booking</h6>
        <form method="GET" action="{{ route('user.tracking.show') }}" class="row g-2">
            <div class="col-md-8">
                <input type="text" name="code" class="form-control"
                       placeholder="Masukkan kode booking (contoh: LDR20240501...)">
            </div>
            <div class="col-md-4">
                <button class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> Cek Status
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Daftar pesanan --}}
<h6 class="fw-semibold mb-2">Semua Pesanan Saya</h6>
<div class="row g-3">
    @forelse($bookings as $b)
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="fw-bold small">{{ $b->booking_code }}</span>
                    <span class="badge bg-{{ $b->getStatusColor() }} small">
                        {{ $b->getStatusLabel() }}
                    </span>
                </div>
                <div class="text-muted small mb-1">{{ $b->package->name }}</div>
                <div class="fw-semibold small mb-2">
                    Rp {{ number_format($b->total_price, 0, ',', '.') }}
                </div>
                <div class="text-muted" style="font-size:.75rem">
                    Booking: {{ $b->created_at->format('d M Y') }}
                </div>
                @if($b->estimated_finish)
                <div class="text-muted" style="font-size:.75rem">
                    Est. Selesai: {{ $b->estimated_finish->format('d M Y') }}
                </div>
                @endif
                <a href="{{ route('user.bookings.show', $b) }}"
                   class="btn btn-sm btn-outline-primary mt-2">
                    <i class="bi bi-geo-alt"></i> Lihat Tracking
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center text-muted py-5">
        <i class="bi bi-geo-alt fs-1 d-block mb-2 opacity-25"></i>
        Belum ada pesanan.
        <a href="{{ route('user.bookings.create') }}">Buat booking sekarang</a>
    </div>
    @endforelse
</div>
@endsection
