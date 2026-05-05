@extends('layouts.admin')
@section('title', 'Tracking')
@section('page-title', 'Tracking Pesanan')

@section('content')
{{-- Search --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-2">
            <div class="col-md-9">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Cari kode booking..."
                       value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary btn-sm w-100">Cari</button>
            </div>
        </form>
    </div>
</div>

@forelse($bookings as $b)
<div class="card border-0 shadow-sm mb-3">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
        <div>
            <span class="fw-bold">{{ $b->booking_code }}</span>
            <span class="text-muted ms-2 small">— {{ $b->user->name }}</span>
            <span class="text-muted ms-1 small">· {{ $b->package->name }}</span>
        </div>
        <span class="badge bg-{{ $b->getStatusColor() }}">{{ $b->getStatusLabel() }}</span>
    </div>
    <div class="card-body">
        <div class="row g-3 align-items-start">
            {{-- Timeline --}}
            <div class="col-md-6">
                <div class="small text-muted fw-semibold mb-2">Riwayat Tracking</div>
                @forelse($b->trackingHistories->take(4) as $t)
                <div class="d-flex gap-2 mb-2">
                    <span class="badge bg-{{ \App\Models\Booking::$statusLabels[$t->status]['color'] ?? 'secondary' }}"
                          style="font-size:.6rem;height:fit-content;margin-top:3px">●</span>
                    <div>
                        <div class="small fw-semibold">
                            {{ \App\Models\Booking::$statusLabels[$t->status]['label'] ?? $t->status }}
                        </div>
                        <div class="text-muted" style="font-size:.73rem">
                            {{ $t->created_at->format('d M Y, H:i') }}
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-muted small">Belum ada tracking</div>
                @endforelse
            </div>

            {{-- Update Form --}}
            <div class="col-md-6">
                <div class="small text-muted fw-semibold mb-2">Update Status</div>
                <form method="POST" action="{{ route('admin.tracking.update', $b) }}">
                    @csrf
                    <div class="row g-2">
                        <div class="col-7">
                            <select name="status" class="form-select form-select-sm" required>
                                @foreach(array_keys(\App\Models\Booking::$statusLabels) as $s)
                                    <option value="{{ $s }}" {{ $b->status==$s?'selected':'' }}>
                                        {{ \App\Models\Booking::$statusLabels[$s]['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-5">
                            <button class="btn btn-primary btn-sm w-100">
                                <i class="bi bi-arrow-up-circle"></i> Update
                            </button>
                        </div>
                        <div class="col-12">
                            <input type="text" name="description" class="form-control form-control-sm"
                                   placeholder="Keterangan (opsional)">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@empty
<div class="text-center text-muted py-5">
    <i class="bi bi-geo-alt fs-1 d-block mb-2 opacity-25"></i>
    Tidak ada data tracking ditemukan
</div>
@endforelse

<div class="mt-2">{{ $bookings->links() }}</div>
@endsection
