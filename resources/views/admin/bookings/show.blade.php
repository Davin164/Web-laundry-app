@extends('layouts.admin')
@section('title', 'Detail Booking')
@section('page-title', 'Detail Booking')

@section('content')
<div class="row g-3">
    {{-- Kiri: Info + Update --}}
    <div class="col-lg-8">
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
                        <div class="small text-muted">Nama User</div>
                        <div class="fw-semibold">{{ $booking->user->name }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="small text-muted">No. Telepon</div>
                        <div>{{ $booking->user->phone ?? '-' }}</div>
                    </div>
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
                        <div class="small text-muted">Qty</div>
                        <div>{{ $booking->quantity }} pcs</div>
                    </div>
                    @endif
                    <div class="col-sm-6">
                        <div class="small text-muted">Total Biaya</div>
                        <div class="fw-bold text-success fs-5">
                            {{-- Menampilkan Harga Riil (Berat x Harga Paket) --}}
                            Rp {{ number_format($booking->weight * ($booking->package->price ?? 0), 0, ',', '.') }}
                        </div>
                        <div class="text-muted" style="font-size: 0.75rem;">
                            Rincian: {{ $booking->weight }} kg x Rp {{ number_format($booking->package->price, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Update Berat (kg)</label>
                        <input type="number" name="weight" step="0.1" class="form-control"
                            value="{{ $booking->weight }}" placeholder="Masukkan berat riil...">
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
                        <div class="small text-muted">Catatan User</div>
                        <div class="bg-light rounded p-2 small">{{ $booking->notes }}</div>
                    </div>
                    @endif
                    @if($booking->admin_notes)
                    <div class="col-12">
                        <div class="small text-muted">Catatan Admin</div>
                        <div class="bg-warning bg-opacity-10 rounded p-2 small">{{ $booking->admin_notes }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Update Status --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-semibold">Update Status Booking</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.bookings.update', $booking) }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Status Baru</label>
                            <select name="status" class="form-select" required>
                                @foreach($statuses as $s)
                                    <option value="{{ $s }}"
                                        {{ $booking->status == $s ? 'selected' : '' }}>
                                        {{ \App\Models\Booking::$statusLabels[$s]['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Tanggal Selesai</label>
                            <input type="date" name="finished_at" class="form-control"
                                   value="{{ $booking->finished_at?->format('Y-m-d') }}"
                                   min="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Keterangan Tracking</label>
                            <input type="text" name="tracking_note" class="form-control"
                                   placeholder="Contoh: Cucian sedang dalam proses pencucian...">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Catatan Admin</label>
                            <textarea name="admin_notes" class="form-control" rows="2"
                                      placeholder="Catatan internal admin...">{{ $booking->admin_notes }}</textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-arrow-repeat"></i> Update Status
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Kanan: Timeline Tracking --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-clock-history"></i> Riwayat Tracking
                </h6>
            </div>
            <div class="card-body">
                @forelse($booking->trackingHistories as $t)
                <div class="d-flex gap-3 mb-3">
                    <div style="min-width:32px">
                        <div class="rounded-circle bg-{{ \App\Models\Booking::$statusLabels[$t->status]['color'] ?? 'secondary' }}
                                    d-flex align-items-center justify-content-center mx-auto"
                             style="width:32px;height:32px">
                            <i class="bi bi-check-lg text-white small"></i>
                        </div>
                        @if(!$loop->last)
                            <div class="border-start ms-3 mt-1" style="height:20px"></div>
                        @endif
                    </div>
                    <div>
                        <div class="fw-semibold small">
                            {{ \App\Models\Booking::$statusLabels[$t->status]['label'] ?? $t->status }}
                        </div>
                        @if($t->description)
                            <div class="text-muted" style="font-size:.78rem">{{ $t->description }}</div>
                        @endif
                        <div class="text-muted" style="font-size:.72rem">
                            {{ $t->created_at->format('d M Y, H:i') }}
                            @if($t->updatedBy) · {{ $t->updatedBy->name }} @endif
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

<div class="mt-3">
    <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary btn-sm">
        ← Kembali ke Daftar Booking
    </a>
</div>
@endsection
