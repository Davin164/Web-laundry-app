@extends('layouts.user')
@section('title', 'Detail Pesanan')

@section('content')
<div class="row justify-content-center">
<div class="col-md-8">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">Detail Pesanan</h5>
    <a href="{{ route('user.bookings.index') }}" class="btn btn-sm btn-outline-secondary">
        ← Kembali
    </a>
</div>

{{-- Info Booking --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <span class="fw-bold">{{ $booking->booking_code }}</span>
        <span class="badge bg-{{ $booking->getStatusColor() }} fs-6">
            {{ $booking->getStatusLabel() }}
        </span>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-sm-6">
                <div class="small text-muted">Paket</div>
                <div class="fw-semibold">{{ $booking->package->name }}</div>
            </div>
            <div class="col-sm-6">
                <div class="small text-muted">Tipe</div>
                <div>{{ $booking->package->getTypeLabel() }}</div>
            </div>
            @if($booking->weight)
            <div class="col-sm-6">
                <div class="small text-muted">Berat</div>
                <div>{{ $booking->weight }} kg</div>
            </div>
            @endif
            @if($booking->quantity > 1)
            <div class="col-sm-6">
                <div class="small text-muted">Jumlah</div>
                <div>{{ $booking->quantity }} pcs</div>
            </div>
            @endif
            <div class="col-sm-6">
                <div class="small text-muted">Total Biaya</div>
                <div class="fw-bold text-success fs-5">
                    Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                </div>
            </div>
            <div class="col-sm-6">
                <div class="small text-muted">Tanggal Booking</div>
                <div>{{ $booking->created_at->format('d M Y, H:i') }}</div>
            </div>
            @if($booking->pickup_date)
            <div class="col-sm-6">
                <div class="small text-muted">Tanggal Jemput</div>
                <div>{{ $booking->pickup_date->format('d M Y') }}</div>
            </div>
            @endif
            @if($booking->estimated_finish)
            <div class="col-sm-6">
                <div class="small text-muted">Est. Selesai</div>
                <div>{{ $booking->estimated_finish->format('d M Y') }}</div>
            </div>
            @endif
            @if($booking->pickup_address)
            <div class="col-12">
                <div class="small text-muted">Alamat Jemput</div>
                <div>{{ $booking->pickup_address }}</div>
            </div>
            @endif
            @if($booking->notes)
            <div class="col-12">
                <div class="small text-muted">Catatan Kamu</div>
                <div class="bg-light rounded p-2 small">{{ $booking->notes }}</div>
            </div>
            @endif
            @if($booking->admin_notes)
            <div class="col-12">
                <div class="small text-muted">Catatan dari Admin</div>
                <div class="alert alert-info py-2 mb-0 small">
                    <i class="bi bi-info-circle me-1"></i>{{ $booking->admin_notes }}
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Tracking Timeline --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-semibold">
            <i class="bi bi-geo-alt text-primary"></i> Status Tracking
        </h6>
    </div>
    <div class="card-body">
        @forelse($booking->trackingHistories as $t)
        <div class="d-flex gap-3 mb-3">
            <div style="min-width:36px;text-align:center">
                <div class="rounded-circle bg-{{ \App\Models\Booking::$statusLabels[$t->status]['color'] ?? 'secondary' }}
                            d-flex align-items-center justify-content-center mx-auto"
                     style="width:36px;height:36px">
                    <i class="bi bi-check-lg text-white"></i>
                </div>
                @if(!$loop->last)
                    <div class="border-start mx-auto mt-1" style="height:18px;width:0"></div>
                @endif
            </div>
            <div>
                <div class="fw-semibold small">
                    {{ \App\Models\Booking::$statusLabels[$t->status]['label'] ?? $t->status }}
                </div>
                @if($t->description)
                    <div class="text-muted small">{{ $t->description }}</div>
                @endif
                <div class="text-muted" style="font-size:.72rem">
                    {{ $t->created_at->format('d M Y, H:i') }}
                </div>
            </div>
        </div>
        @empty
        <p class="text-muted small">Belum ada riwayat tracking</p>
        @endforelse
    </div>
</div>

</div>
</div>
@endsection
