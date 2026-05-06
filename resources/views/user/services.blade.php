@extends('layouts.user')

@section('title', 'Layanan & Paket — Reng Laundry')

@section('content')
<div class="row g-4">
<style>
.filter-btn {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
    color: rgba(255,255,255,0.6);
    transition: all 0.2s;
}
.filter-btn:hover {
    background: rgba(96,165,250,0.1);
    border-color: rgba(96,165,250,0.3);
    color: #60a5fa;
}
.filter-btn.active {
    background: rgba(96,165,250,0.15);
    border-color: rgba(96,165,250,0.4);
    color: #60a5fa;
    font-weight: 600;
}
</style>
    <div class="col-12">
        <div class="position-relative overflow-hidden rounded-4 p-5" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 60%, #0f172a 100%); border: 1px solid rgba(96,165,250,0.12);">
            <div style="position:absolute;width:260px;height:260px;border-radius:50%;background:radial-gradient(circle, rgba(96,165,250,0.12) 0%, transparent 70%);top:-80px;right:-60px;pointer-events:none;"></div>
            <div style="position:absolute;width:180px;height:180px;border-radius:50%;background:radial-gradient(circle, rgba(139,92,246,0.10) 0%, transparent 70%);bottom:-60px;left:10%;pointer-events:none;"></div>

            <div class="position-relative">
                <div class="text-info small fw-bold text-uppercase mb-2" style="letter-spacing: 3px; font-size: 0.65rem;">
                    <i class="bi bi-grid-3x3-gap-fill me-1"></i> Paket & Harga
                </div>
                <h1 class="fw-bold text-white mb-2" style="font-size: 2rem; line-height: 1.25;">
                    Layanan Laundry<br>
                    <span style="background: linear-gradient(90deg, #60a5fa, #a78bfa); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Profesional & Terjangkau</span>
                </h1>
                <p class="text-white-50 mb-0" style="font-size: 0.88rem; max-width: 460px;">
                    Pilih paket yang sesuai kebutuhanmu. Semua paket sudah termasuk jemput-antar gratis dalam radius layanan kami.
                </p>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="text-white-50 small me-1" style="font-size: 0.75rem;">Filter:</span>
            <button class="btn btn-sm filter-btn active" data-filter="all" style="font-size: 0.75rem; border-radius: 20px; padding: 0.3rem 1rem;">
                Semua Paket
            </button>
            <button class="btn btn-sm filter-btn" data-filter="kiloan" style="font-size: 0.75rem; border-radius: 20px; padding: 0.3rem 1rem;">
                <i class="bi bi-weight me-1"></i> Per Kilogram
            </button>
            <button class="btn btn-sm filter-btn" data-filter="satuan" style="font-size: 0.75rem; border-radius: 20px; padding: 0.3rem 1rem;">
                <i class="bi bi-tag me-1"></i> Per Satuan
            </button>
            <div class="ms-auto">
                <span class="text-white-50" style="font-size: 0.75rem;">
                    <i class="bi bi-box-seam me-1"></i>
                    <span id="packageCount">{{ $packages->count() }}</span> paket tersedia
                </span>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="row g-3" id="packagesGrid">
            @foreach($packages as $p)
            <div class="col-12 col-sm-6 col-lg-4 package-item" data-type="{{ $p->type }}">
                <div class="card h-100 border-0 position-relative overflow-hidden package-card"
                     style="background: rgba(30, 41, 59, 0.7); border-radius: 20px; border: 1px solid rgba(255,255,255,0.06) !important; transition: all 0.3s ease;">
                    <div class="position-absolute top-0 start-0 h-100" style="width: 3px; background: linear-gradient(180deg, #60a5fa 0%, #a78bfa 100%); border-radius: 20px 0 0 20px;"></div>
                    <div class="position-absolute top-0 end-0 m-3">
                        <span class="badge" style="font-size: 0.6rem; padding: 0.3rem 0.65rem; border-radius: 20px;
                            background: {{ $p->type == 'kiloan' ? 'rgba(96,165,250,0.15)' : 'rgba(167,139,250,0.15)' }};
                            color: {{ $p->type == 'kiloan' ? '#60a5fa' : '#a78bfa' }};
                            border: 1px solid {{ $p->type == 'kiloan' ? 'rgba(96,165,250,0.3)' : 'rgba(167,139,250,0.3)' }};">
                            {{ $p->type == 'kiloan' ? '⚖ Per Kg' : '🏷 Per Pcs' }}
                        </span>
                    </div>

                    <div class="card-body p-4 ps-5 pb-4">
                        <h5 class="fw-bold mb-1" style="color: #f1f5f9; font-size: 1rem;">{{ $p->name }}</h5>
                        <p class="text-white-50 mb-3" style="font-size: 0.78rem; line-height: 1.6; min-height: 48px;">{{ $p->description }}</p>
                        <div class="mb-3 pb-3" style="border-bottom: 1px solid rgba(255,255,255,0.07);">
                            <div class="d-flex align-items-baseline gap-1">
                                <span class="fw-bold" style="font-size: 1.45rem; color: #60a5fa;">Rp {{ number_format($p->price, 0, ',', '.') }}</span>
                                <span class="text-white-50" style="font-size: 0.72rem;">/ {{ $p->type == 'satuan' ? 'pcs' : 'kg' }}</span>
                            </div>
                        </div>
                        <div class="d-flex flex-column gap-2">
                            <div class="d-flex align-items-center gap-2 text-white-50" style="font-size: 0.75rem;">
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                     style="width: 24px; height: 24px; background: rgba(16,185,129,0.12);">
                                    <i class="bi bi-clock text-success" style="font-size: 0.65rem;"></i>
                                </div>
                                <span>Estimasi <strong class="text-white">{{ $p->estimated_days }} hari</strong> pengerjaan</span>
                            </div>
                            <div class="d-flex align-items-center gap-2 text-white-50" style="font-size: 0.75rem;">
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                     style="width: 24px; height: 24px; background: rgba(96,165,250,0.10);">
                                    <i class="bi bi-truck text-info" style="font-size: 0.65rem;"></i>
                                </div>
                                <span>Jemput & antar <strong class="text-white">gratis</strong></span>
                            </div>
                            <div class="d-flex align-items-center gap-2 text-white-50" style="font-size: 0.75rem;">
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                     style="width: 24px; height: 24px; background: rgba(251,191,36,0.10);">
                                    <i class="bi bi-shield-check text-warning" style="font-size: 0.65rem;"></i>
                                </div>
                                <span>Garansi <strong class="text-white">100% bersih</strong></span>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
            @endforeach
        </div>
        <div id="emptyState" class="text-center py-5 d-none">
            <div style="font-size: 3rem; opacity: 0.3;">📦</div>
            <p class="text-white-50 mt-2" style="font-size: 0.85rem;">Tidak ada paket untuk filter ini.</p>
        </div>
    </div>
    <div class="col-12">
        <div class="card border-0 p-4" style="background: rgba(16,185,129,0.06); border-radius: 20px; border: 1px solid rgba(16,185,129,0.12) !important;">
            <div class="row g-3 align-items-center">
                <div class="col-md-8">
                    <h6 class="fw-bold text-white mb-1" style="font-size: 0.9rem;">
                        <i class="bi bi-info-circle-fill text-success me-2"></i> Informasi Penting
                    </h6>
                    <ul class="mb-0 text-white-50" style="font-size: 0.78rem; line-height: 2; padding-left: 1.2rem;">
                        <li>Minimum order untuk paket kiloan adalah <strong class="text-white">2 kg</strong>.</li>
                        <li>Layanan jemput-antar tersedia dalam radius <strong class="text-white">10 km</strong> dari lokasi kami.</li>
                        <li>Pembayaran dapat dilakukan saat pengambilan atau via transfer bank.</li>
                        <li>Jika ada kerusakan atau ketidakberesan, hubungi kami dalam <strong class="text-white">24 jam</strong>.</li>
                    </ul>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="{{ route('user.bookings.create') }}" class="btn btn-success px-4 fw-semibold" style="font-size: 0.82rem; border-radius: 10px;">
                        <i class="bi bi-calendar-plus me-1"></i> Booking Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 mb-5">
        <div class="text-center mb-4">
            <div class="text-info small fw-bold text-uppercase mb-1" style="letter-spacing: 2px; font-size: 0.65rem;">Pertanyaan Umum</div>
            <h5 class="fw-bold text-white mb-0">❓ FAQ Layanan</h5>
        </div>
        <div class="accordion" id="faqAccordion" style="--bs-accordion-bg: transparent;">
            @php
            $faqs = [
                ['q' => 'Bagaimana cara menghitung biaya laundry kiloan?', 'a' => 'Biaya dihitung berdasarkan berat aktual cucian saat ditimbang oleh kurir kami. Berat minimum 2 kg, lebih dari itu dihitung kelipatan 0.5 kg.'],
                ['q' => 'Apakah ada biaya tambahan untuk jemput-antar?', 'a' => 'Tidak ada biaya tambahan! Layanan jemput dan antar sudah termasuk dalam harga paket untuk area dalam radius 10 km.'],
                ['q' => 'Berapa lama waktu pengerjaan?', 'a' => 'Waktu pengerjaan berbeda tiap paket, mulai dari 1 hari (express) hingga 3 hari (reguler). Estimasi tertera di masing-masing kartu paket.'],
                ['q' => 'Apa yang terjadi jika pakaian saya rusak atau hilang?', 'a' => 'Kami bertanggung jawab penuh. Hubungi kami dalam 24 jam setelah pengambilan dan kami akan mengganti sesuai kebijakan garansi kami.'],
            ];
            @endphp
            @foreach($faqs as $i => $faq)
            <div class="mb-2">
                <div class="card border-0" style="background: rgba(30,41,59,0.5); border-radius: 12px; border: 1px solid rgba(255,255,255,0.06) !important;">
                    <div class="card-header border-0 p-0" style="background: transparent;">
                        <button class="btn w-100 text-start d-flex justify-content-between align-items-center px-4 py-3 text-white fw-semibold collapsed"
                                data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}"
                                style="font-size: 0.82rem; background: transparent; border: none; box-shadow: none;">
                            {{ $faq['q'] }}
                            <i class="bi bi-chevron-down flex-shrink-0 ms-2 text-info" style="font-size: 0.75rem; transition: transform 0.3s;"></i>
                        </button>
                    </div>
                    <div id="faq{{ $i }}" class="collapse" data-bs-parent="#faqAccordion">
                        <div class="px-4 pb-3 text-white-50" style="font-size: 0.8rem; line-height: 1.7;">
                            {{ $faq['a'] }}
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const items = document.querySelectorAll('.package-item');
    const emptyState = document.getElementById('emptyState');
    const countEl = document.getElementById('packageCount');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const filter = this.dataset.filter;
            let visible = 0;

            items.forEach(item => {
                const match = filter === 'all' || item.dataset.type === filter;
                item.style.display = match ? '' : 'none';
                if (match) visible++;
            });

            countEl.textContent = visible;
            emptyState.classList.toggle('d-none', visible > 0);
        });
    });

    document.querySelectorAll('.package-card').forEach(card => {
        card.addEventListener('mouseenter', function () {
            this.style.transform = 'translateY(-5px)';
            this.style.borderColor = 'rgba(96,165,250,0.25)';
        });
        card.addEventListener('mouseleave', function () {
            this.style.transform = 'translateY(0)';
            this.style.borderColor = 'rgba(255,255,255,0.06)';
        });
    });

    document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(btn => {
        btn.addEventListener('click', function () {
            const icon = this.querySelector('.bi-chevron-down');
            const isOpen = !this.classList.contains('collapsed');
            icon.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
        });
    });
});
</script>


@endpush
