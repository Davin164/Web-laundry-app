@extends('layouts.user')

@section('title', 'Detail Pesanan — Reng Laundry')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-white mb-0">Detail Pesanan</h4>
    <a href="{{ route('user.bookings.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card border-0 shadow-lg" style="background: #1e293b; border-radius: 24px; overflow: hidden;">
    <div class="card-body p-4 p-md-5">
        {{-- Bagian 1: Header & Status --}}
        <div class="d-flex justify-content-between align-items-start mb-5">
            <div>
                <div class="text-white-50 small mb-1 text-uppercase fw-bold" style="letter-spacing: 1px;">ID Booking</div>
                <h4 class="fw-bold text-info mb-0">{{ $booking->booking_code }}</h4>
            </div>
            <span class="badge rounded-pill px-4 py-2"
                  style="background: {{ $booking->status == 'cancelled' ? '#ef4444' : '#3b82f6' }}; font-size: 0.75rem; font-weight: 700;">
                {{ strtoupper($booking->status) }}
            </span>
        </div>

        {{-- Bagian 2: Detail Informasi Utama --}}
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="text-white-50 small mb-1 text-uppercase fw-bold" style="font-size: 0.7rem;">Paket Laundry</div>
                <h3 class="fw-bold text-white mb-1">{{ $booking->package->name }}</h3>
                <div class="fs-4 fw-bold text-success">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</div>
                <div class="text-white-50 small mt-2 bg-dark bg-opacity-25 d-inline-block px-2 py-1 rounded">
                    Rincian: {{ $booking->weight ?? 0 }} kg x Rp {{ number_format($booking->package->price, 0, ',', '.') }}
                </div>
            </div>
            <div class="col-md-6">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="text-white-50 small mb-1 text-uppercase fw-bold" style="font-size: 0.7rem;">Pelanggan</div>
                        <div class="text-white fw-bold">{{ $booking->user->name }}</div>
                        <div class="text-white-50 small">{{ $booking->user->phone ?? '-' }}</div>
                    </div>
                    <div class="col-12 mt-3">
                        <div class="text-white-50 small mb-1 text-uppercase fw-bold" style="font-size: 0.7rem;">Alamat Penjemputan</div>
                        <div class="text-white small">{{ $booking->pickup_address ?? 'Antar Sendiri' }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bagian 3: Area Catatan --}}
        <div class="row g-3 mb-5">
            <div class="col-md-6">
                <div class="p-3 h-100" style="background: rgba(15, 23, 42, 0.4); border-radius: 15px; border: 1px solid rgba(255,255,255,0.05);">
                    <div class="text-info small mb-2 text-uppercase fw-bold" style="font-size: 0.65rem;">Catatan Anda</div>
                    <div class="text-white small fst-italic">"{{ $booking->notes ?? 'Tidak ada catatan khusus.' }}"</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 h-100" style="background: rgba(139, 92, 246, 0.05); border-radius: 15px; border: 1px solid rgba(139, 92, 246, 0.2);">
                    <div class="text-purple small mb-2 text-uppercase fw-bold" style="font-size: 0.65rem; color: #a78bfa;">Pesan dari Admin</div>
                    <div class="text-white small">"{{ $booking->admin_notes ?? 'Cucianmu segera kami proses ya!' }}"</div>
                </div>
            </div>
        </div>

        {{-- Bagian 4: Riwayat Tracking (Disatukan) --}}
        <div class="mt-5 pt-4 border-top border-secondary">
            <h6 class="fw-bold text-white mb-4"><i class="bi bi-clock-history me-2 text-info"></i>Riwayat Status & Progres</h6>

            <div class="ps-2">
                @forelse($booking->trackingHistories()->latest()->get() as $track)
                <div class="position-relative ps-4 pb-4" style="border-left: 2px solid {{ $track->status == 'cancelled' ? '#ef4444' : '#3b82f6' }};">
                    {{-- Dot --}}
                    <div class="position-absolute" style="left: -9px; top: 0; width: 16px; height: 16px; border-radius: 50%; background: {{ $track->status == 'cancelled' ? '#ef4444' : '#3b82f6' }}; border: 3px solid #1e293b;"></div>

                    <div class="d-flex flex-column">
                        <span class="fw-bold {{ $track->status == 'cancelled' ? 'text-danger' : 'text-info' }} small text-uppercase mb-1" style="letter-spacing: 0.5px;">
                            {{ $track->status }}
                        </span>
                        @if($track->description)
                            <span class="text-white mb-2" style="font-size: 0.9rem;">{{ $track->description }}</span>
                        @endif
                        {{-- Warna Waktu Diperbaiki ke text-white-50 agar kelihatan --}}
                        <span class="text-white-50" style="font-size: 0.75rem;">
                            <i class="bi bi-calendar3 me-1"></i> {{ $track->created_at->isoFormat('DD MMMM YYYY, HH:mm') }}
                        </span>
                    </div>
                </div>
                @empty
                <div class="text-center py-3 text-white-50 small italic">Belum ada pembaruan status.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
