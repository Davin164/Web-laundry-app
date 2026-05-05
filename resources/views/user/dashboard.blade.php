@extends('layouts.user')

@section('title', 'Dashboard — Reng Laundry')

@section('content')
<div class="row g-4">
    {{-- 1. BAGIAN ALERT SUKSES (DITARUH DI SINI) --}}
    @if(session('success'))
    <div class="col-12">
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-lg mb-0" role="alert" style="background: rgba(16, 185, 129, 0.2); color: #10b981; border-radius: 12px;">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                <div>
                    <strong class="d-block" style="font-size: 0.85rem;">Berhasil!</strong>
                    <span style="font-size: 0.75rem;">{{ session('success') }}</span>
                </div>
            </div>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close" style="filter: invert(1); scale: 0.8;"></button>
        </div>
    </div>
    @endif

    {{-- 2. Hero Section --}}
    <div class="col-12">
        <div class="card border-0 p-4 shadow-lg" style="background: linear-gradient(225deg, #4c1d95 0%, #1e1b4b 100%); overflow: hidden;">
            <div class="row align-items-center">
                <div class="col-md-8 text-white">
                    <h1 class="fw-bold mb-2">Halo, {{ auth()->user()->name }}! 👋</h1>
                    <p class="mb-4 text-white-50">Cucian menumpuk? Tenang, Reng Laundry siap bersihkan pakaianmu sampai kinclong.</p>
                    <a href="{{ route('user.bookings.create') }}" class="btn btn-primary px-4 py-2">
                        <i class="bi bi-plus-lg me-1"></i> Mulai Booking
                    </a>
                </div>
                {{-- Menampilkan Avatar di Hero --}}
                <div class="col-md-4 text-center d-none d-md-block">
                    @if(auth()->user()->avatar)
                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}" class="rounded-circle border border-4 border-white border-opacity-10 shadow-lg" style="width: 120px; height: 120px; object-fit: cover;">
                    @else
                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center mx-auto shadow-lg" style="width: 120px; height: 120px; font-size: 3rem; font-weight: bold;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- 3. Paket Pilihan --}}
    <div class="col-12 mt-5">
        <h5 class="fw-bold mb-4">✨ Paket Laundry Pilihan</h5>
        <div class="row g-3">
            @foreach($packages as $p)
            <div class="col-6 col-md-4">
                <div class="card h-100 p-3 shadow-sm border-0" style="background: rgba(30, 41, 59, 0.5);">
                    <div class="d-flex justify-content-between align-items-start">
                        <h6 class="fw-bold mb-1" style="color: #60a5fa; font-size: 0.9rem;">{{ $p->name }}</h6>
                        <span class="badge bg-dark text-info" style="font-size: 0.65rem;">Rp {{ number_format($p->price, 0, ',', '.') }}</span>
                    </div>
                    <p class="text-white-50 mb-0 mt-2" style="font-size: 0.75rem;">{{ $p->description }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- 4. Testimoni --}}
    <div class="col-12 mt-5 mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4 text-white">
            <h5 class="fw-bold mb-0">💬 Apa Kata Mereka?</h5>
            <a href="{{ route('user.testimoni.list') }}" class="btn btn-sm btn-outline-info" style="font-size: 0.75rem;">Lihat Semua</a>
        </div>
        <div class="row g-3">
            @foreach($testimonis as $t)
            <div class="col-6 col-md-4">
                <div class="card h-100 p-3 border-0 shadow-sm" style="background: rgba(30, 41, 59, 0.5);">
                    <div class="text-warning mb-2" style="font-size: 0.7rem;">
                        {{ str_repeat('★', $t->rating) }}{{ str_repeat('☆', 5 - $t->rating) }}
                    </div>
                    <p class="small fst-italic mb-3 text-white-50" style="font-size: 0.75rem;">"{{ $t->review }}"</p>
                    <div class="mt-auto pt-2 border-top border-secondary d-flex align-items-center gap-2">
                        @if($t->user->avatar)
                            <img src="{{ asset('storage/' . $t->user->avatar) }}" class="rounded-circle" style="width: 20px; height: 20px; object-fit: cover;">
                        @else
                            <div class="bg-secondary rounded-circle" style="width: 20px; height: 20px; font-size: 0.5rem; display: flex; align-items: center; justify-content: center; color: white;">
                                {{ strtoupper(substr($t->user->name, 0, 1)) }}
                            </div>
                        @endif
                        <span class="fw-bold text-white" style="font-size: 0.7rem;">{{ $t->user->name }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
