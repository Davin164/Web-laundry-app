@extends('layouts.user')

@section('title', 'Dashboard — Reng Laundry')

@section('content')
<div class="row g-4">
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

    {{-- HERO SECTION --}}
    <div class="col-12">
        <div class="card border-0 shadow-lg position-relative overflow-hidden" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #0f172a 100%); border-radius: 24px; min-height: 320px;">
            <div class="card-body p-5 d-flex align-items-center">
                <div class="row align-items-center w-100">
                    <div class="col-md-7 text-white">
                        <div class="text-info small fw-bold mb-2 text-uppercase" style="letter-spacing: 2px; font-size: 0.7rem;">
                            <i class="bi bi-stars me-1"></i> Laundry Premium
                        </div>
                        <h1 class="fw-bold mb-3" style="font-size: 2.2rem; line-height: 1.2;">
                            Pakaian Bersih,<br>
                            <span style="color: #60a5fa;">Hidup Lebih Ringan.</span>
                        </h1>
                        <p class="text-white-50 mb-4" style="font-size: 0.95rem; max-width: 420px;">
                            Kami jemput, cuci profesional, dan antar kembali ke pintumu. Cepat, bersih, dan terpercaya.
                        </p>
                        <div class="d-flex gap-3 flex-wrap">
                            <a href="{{ route('user.bookings.create') }}" class="btn btn-primary px-4 py-2 fw-semibold">
                                <i class="bi bi-plus-lg me-1"></i> Mulai Booking
                            </a>
                            <a href="{{ route('user.bookings.index') }}" class="btn btn-outline-light px-4 py-2 fw-semibold">
                                <i class="bi bi-list-ul me-1"></i> Pesanan Saya
                            </a>
                        </div>
                    </div>
                    <div class="col-md-5 text-center d-none d-md-block position-relative">
                        <div style="font-size: 8rem; line-height: 1; opacity: 0.15; position: absolute; right: 20px; top: 50%; transform: translateY(-50%);">👕</div>
                        <div class="d-flex flex-column gap-3 align-items-end pe-3">
                            <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background: rgba(255,255,255,0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.08);">
                                @if(auth()->user()->avatar)
                                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" class="rounded-circle" style="width: 48px; height: 48px; object-fit: cover;">
                                @else
                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width: 48px; height: 48px; font-size: 1.3rem;">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div class="text-start">
                                    <div class="text-white fw-bold" style="font-size: 0.85rem;">{{ auth()->user()->name }}</div>
                                    <div class="text-white-50" style="font-size: 0.7rem;">Pelanggan Reng Laundry</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- decorative circles --}}
            <div style="position:absolute; width:300px; height:300px; border-radius:50%; background: rgba(96,165,250,0.04); top:-80px; right:-80px; pointer-events:none;"></div>
            <div style="position:absolute; width:200px; height:200px; border-radius:50%; background: rgba(139,92,246,0.06); bottom:-60px; left:30%; pointer-events:none;"></div>
        </div>
    </div>

    {{-- CARA KERJA --}}
    <div class="col-12 mt-3">
        <div class="text-center mb-4">
            <div class="text-info small fw-bold text-uppercase mb-1" style="letter-spacing: 2px; font-size: 0.7rem;">Mudah & Cepat</div>
            <h4 class="fw-bold text-white mb-0">Cara Kerja Reng Laundry</h4>
        </div>
        <div class="row g-3">
            <div class="col-md-4">
                <div class="card border-0 h-100 text-center p-4" style="background: rgba(30, 41, 59, 0.6); border-radius: 20px; border: 1px solid rgba(255,255,255,0.05) !important;">
                    <div class="mb-3" style="font-size: 2.5rem;">📦</div>
                    <div class="fw-bold text-white mb-2">1. Booking Online</div>
                    <p class="text-white-50 mb-0" style="font-size: 0.8rem;">Pilih paket, isi alamat, dan tentukan tanggal jemput. Semua bisa dilakukan dalam hitungan menit.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 h-100 text-center p-4" style="background: rgba(30, 41, 59, 0.6); border-radius: 20px; border: 1px solid rgba(96,165,250,0.15) !important;">
                    <div class="mb-3" style="font-size: 2.5rem;">🛵🧺</div>
                    <div class="fw-bold text-white mb-2">2. Kami Jemput & Cuci</div>
                    <p class="text-white-50 mb-0" style="font-size: 0.8rem;">Kurir kami menjemput cucianmu, lalu diproses oleh tim profesional dengan standar kebersihan tinggi.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 h-100 text-center p-4" style="background: rgba(30, 41, 59, 0.6); border-radius: 20px; border: 1px solid rgba(255,255,255,0.05) !important;">
                    <div class="mb-3" style="font-size: 2.5rem;">✨</div>
                    <div class="fw-bold text-white mb-2">3. Terima Bersih</div>
                    <p class="text-white-50 mb-0" style="font-size: 0.8rem;">Cucian bersih, rapi, dan wangi diantar kembali ke pintumu sesuai estimasi yang dijanjikan.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- STAT STRIP --}}
    <div class="col-12">
        <div class="card border-0 p-4" style="background: rgba(96,165,250,0.08); border-radius: 20px; border: 1px solid rgba(96,165,250,0.15) !important;">
            <div class="row g-3 text-center">
                <div class="col-6 col-md-3">
                    <div class="fw-bold text-info" style="font-size: 1.6rem;">500+</div>
                    <div class="text-white-50 small">Pelanggan Puas</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="fw-bold text-info" style="font-size: 1.6rem;">1 Hari</div>
                    <div class="text-white-50 small">Estimasi Express</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="fw-bold text-info" style="font-size: 1.6rem;">100%</div>
                    <div class="text-white-50 small">Garansi Bersih</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="fw-bold text-info" style="font-size: 1.6rem;">5.0 ★</div>
                    <div class="text-white-50 small">Rating Pelanggan</div>
                </div>
            </div>
        </div>
    </div>

    {{-- PAKET --}}
    <div class="col-12 mt-2">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <div class="text-info small fw-bold text-uppercase mb-1" style="letter-spacing: 2px; font-size: 0.7rem;">Tersedia Untukmu</div>
                <h5 class="fw-bold text-white mb-0">✨ Paket Laundry Pilihan</h5>
            </div>
            <a href="{{ route('user.bookings.create') }}" class="btn btn-sm btn-outline-info" style="font-size: 0.75rem;">Booking Sekarang</a>
        </div>
        <div class="row g-3">
            @foreach($packages as $p)
            <div class="col-6 col-md-4">
                <div class="card h-100 p-3 shadow-sm border-0 position-relative overflow-hidden" style="background: rgba(30, 41, 59, 0.6); border-radius: 16px; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="position:absolute; top:0; left:0; width:4px; height:100%; background: linear-gradient(180deg, #60a5fa, #a78bfa); border-radius: 4px 0 0 4px;"></div>
                    <div class="ps-2">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h6 class="fw-bold mb-0" style="color: #60a5fa; font-size: 0.9rem;">{{ $p->name }}</h6>
                        </div>
                        <div class="fw-bold text-white mb-1" style="font-size: 1rem;">
                            Rp {{ number_format($p->price, 0, ',', '.') }}
                            <span class="text-white-50 fw-normal" style="font-size: 0.7rem;">/ {{ $p->type == 'satuan' ? 'pcs' : 'kg' }}</span>
                        </div>
                        <p class="text-white-50 mb-2" style="font-size: 0.75rem;">{{ $p->description }}</p>
                        <div class="d-flex align-items-center gap-1 text-white-50" style="font-size: 0.7rem;">
                            <i class="bi bi-clock"></i>
                            <span>{{ $p->estimated_days }} hari pengerjaan</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- TESTIMONI --}}
    <div class="col-12 mt-2 mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <div class="text-info small fw-bold text-uppercase mb-1" style="letter-spacing: 2px; font-size: 0.7rem;">Ulasan Nyata</div>
                <h5 class="fw-bold text-white mb-0">💬 Apa Kata Mereka?</h5>
            </div>
            <a href="{{ route('user.testimoni.list') }}" class="btn btn-sm btn-outline-info" style="font-size: 0.75rem;">Lihat Semua</a>
        </div>
        <div class="row g-3">
            @foreach($testimonis as $t)
            <div class="col-6 col-md-4">
                <div class="card h-100 p-4 border-0 shadow-sm" style="background: rgba(30, 41, 59, 0.6); border-radius: 16px; border: 1px solid rgba(255,255,255,0.05) !important;">
                    <div class="text-warning mb-2" style="font-size: 0.85rem; letter-spacing: 2px;">
                        {{ str_repeat('★', $t->rating) }}{{ str_repeat('☆', 5 - $t->rating) }}
                    </div>
                    <p class="fst-italic mb-3 text-white-50 flex-grow-1" style="font-size: 0.8rem; line-height: 1.6;">"{{ $t->review }}"</p>
                    <div class="pt-2 border-top d-flex align-items-center gap-2" style="border-color: rgba(255,255,255,0.07) !important;">
                        @if($t->user->avatar)
                            <img src="{{ asset('storage/' . $t->user->avatar) }}" class="rounded-circle" style="width: 28px; height: 28px; object-fit: cover;">
                        @else
                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 28px; height: 28px; font-size: 0.65rem;">
                                {{ strtoupper(substr($t->user->name, 0, 1)) }}
                            </div>
                        @endif
                        <span class="fw-bold text-white" style="font-size: 0.75rem;">{{ $t->user->name }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
