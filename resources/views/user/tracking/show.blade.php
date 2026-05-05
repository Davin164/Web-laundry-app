@extends('layouts.user')
@section('title', 'Cek Tracking')

@section('content')
<div class="row justify-content-center">
<div class="col-md-7">

<h5 class="fw-bold mb-3">Cek Status Pesanan</h5>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-8">
                <input type="text" name="code" class="form-control"
                       placeholder="Kode booking..."
                       value="{{ request('code') }}" autofocus>
            </div>
            <div class="col-4">
                <button class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> Cek
                </button>
            </div>
        </form>
    </div>
</div>

@if(request()->filled('code'))
    @if($booking)
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <span class="fw-bold">{{ $booking->booking_code }}</span>
            <span class="badge bg-{{ $booking->getStatusColor() }} fs-6">
                {{ $booking->getStatusLabel() }}
            </span>
        </div>
        <div class="card-body">
            <div class="row g-2 mb-3">
                <div class="col-6">
                    <div class="small text-muted">Paket</div>
                    <div class="fw-semibold small">{{ $booking->package->name }}</div>
                </div>
                <div class="col-6">
                    <div class="small text-muted">Total Biaya</div>
                    <div class="fw-bold text-success">
                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                    </div>
                </div>
                @if($booking->estimated_finish)
                <div class="col-6">
                    <div class="small text-muted">Est. Selesai</div>
                    <div class="small">{{ $booking->estimated_finish->format('d M Y') }}</div>
                </div>
                @endif
            </div>
            <hr>
            <h6 class="fw-semibold mb-3">Riwayat Status</h6>
            @foreach($booking->trackingHistories as $t)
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
            @endforeach
        </div>
    </div>
    @else
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle me-2"></i>
        Booking dengan kode <strong>{{ request('code') }}</strong> tidak ditemukan di akun Anda.
    </div>
    @endif
@endif

<div class="mt-3">
    <a href="{{ route('user.tracking.index') }}" class="btn btn-outline-secondary btn-sm">
        ← Kembali
    </a>
</div>

</div>
</div>
@endsection
