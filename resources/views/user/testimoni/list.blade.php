@extends('layouts.user')
@section('title', 'Semua Testimoni — LaundryKu')

@section('content')
<div class="row g-4">
    <div class="col-12 text-center mb-2">
        <h3 class="fw-bold">Apa Kata Pelanggan Kami?</h3>
        <p class="text-muted">Terima kasih atas kepercayaan Anda menggunakan layanan Reng Laundry.</p>
        <a href="{{ route('user.testimoni.index') }}" class="btn btn-primary btn-sm mt-2">
            <i class="bi bi-plus-lg"></i> Berikan Testimoni Anda
        </a>
    </div>

    <div class="row g-3 mt-2">
        @forelse($testimonis as $t)
            <div class="col-6 col-md-4">
                <div class="card border-0 shadow-sm p-3 h-100" style="border-radius: 12px;">
                    <div class="text-warning mb-2" style="font-size: 0.85rem;">
                        {{ str_repeat('★', $t->rating) }}{{ str_repeat('☆', 5 - $t->rating) }}
                    </div>
                    <p class="mb-3 small text-white small fw-medium">"{{ $t->review }}"</p>
                    <div class="d-flex align-items-center gap-2 mt-auto">
                        <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white"
                             style="width:30px;height:30px;font-size: 0.75rem; font-weight: bold;">
                            {{ strtoupper(substr($t->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="fw-bold" style="font-size: 0.75rem;">{{ $t->user->name }}</div>
                            <div class="text-muted" style="font-size: 0.65rem;">Pelanggan Aktif</div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-chat-dots fs-1 text-muted"></i>
                <p class="text-muted mt-2">Belum ada testimoni yang ditampilkan.</p>
            </div>
        @endforelse
    </div>

    {{-- Navigasi Pagination agar tidak kepanjangan di HP --}}
    <div class="d-flex justify-content-center mt-5">
        {{ $testimonis->links() }}
    </div>
</div>
@endsection
