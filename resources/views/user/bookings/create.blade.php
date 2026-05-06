@extends('layouts.user')
@section('title', 'Booking Baru')

@section('content')
<div class="row justify-content-center">
<div class="col-md-8">
<h5 class="fw-bold mb-3">Buat Booking Baru</h5>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        @if($errors->any())
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('user.bookings.store') }}">
            @csrf
            {{-- token --}}
            <div class="mb-3">
                <label class="form-label fw-semibold small">Pilih Paket Laundry</label>
                <select name="package_id" class="form-select" id="pkg" required>
                    <option value="">-- Pilih Paket --</option>
                    @foreach($packages as $p)
                        <option value="{{ $p->id }}"
                                data-type="{{ $p->type }}"
                                data-price="{{ $p->price }}"
                                data-days="{{ $p->estimated_days }}"
                                {{ old('package_id')==$p->id ? 'selected' : '' }}>
                            {{ $p->name }}
                            — Rp {{ number_format($p->price, 0, ',', '.') }}
                            / {{ $p->type == 'satuan' ? 'pcs' : 'kg' }}
                            ({{ $p->estimated_days }} hari)
                        </option>
                    @endforeach
                </select>
            </div>
            <div id="pkg_info" class="alert alert-info py-2 small d-none mb-3"></div>

            <div class="row g-3 mb-3">
                <div class="col-md-5" id="weight_wrap">
                    <label class="form-label fw-semibold small">Berat (kg)</label>
                    <input type="number" name="weight" id="weight"
                           class="form-control" step="0.1" min="0.1"
                           value="{{ old('weight') }}">
                </div>
                <div class="col-md-5" id="qty_wrap" style="display:none">
                    <label class="form-label fw-semibold small">Jumlah (pcs)</label>
                    <input type="number" name="quantity" id="qty"
                           class="form-control" min="1"
                           value="{{ old('quantity', 1) }}">
                </div>
                <div class="col-md-7">
                    <label class="form-label fw-semibold small">Estimasi Biaya</label>
                    <input type="text" id="total_est" class="form-control fw-bold text-success"
                           readonly placeholder="—">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small">
                    Alamat Penjemputan <span class="text-danger">*</span>
                </label>
                <input type="text" name="pickup_address" class="form-control"
                       value="{{ old('pickup_address', auth()->user()->address) }}"
                       placeholder="Alamat lengkap penjemputan" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">
                    Tanggal Jemput <span class="text-danger">*</span>
                </label>
                <input type="date" name="pickup_date" class="form-control"
                       value="{{ old('pickup_date') }}"
                       min="{{ date('Y-m-d') }}" required>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold small">Catatan (opsional)</label>
                <textarea name="notes" class="form-control" rows="2"
                          placeholder="Contoh: ada noda di kemeja putih...">{{ old('notes') }}</textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check-circle"></i> Buat Booking
                </button>
                <a href="{{ route('user.bookings.index') }}"
                   class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection

@push('scripts')
<script>
const pkg    = document.getElementById('pkg');
const wWrap  = document.getElementById('weight_wrap');
const qWrap  = document.getElementById('qty_wrap');
const wInput = document.getElementById('weight');
const qInput = document.getElementById('qty');
const total  = document.getElementById('total_est');
const info   = document.getElementById('pkg_info');

function calc() {
    const opt = pkg.options[pkg.selectedIndex];
    if (!opt || !opt.dataset.price) {
        total.value = '—';
        return;
    }

    const price = parseFloat(opt.dataset.price) || 0;
    const type  = opt.dataset.type;
    const val   = type === 'satuan' ? (parseInt(qInput.value) || 0) : (parseFloat(wInput.value) || 0);

    if (val > 0) {
        total.value = 'Rp ' + (price * val).toLocaleString('id-ID');
    } else {
        total.value = 'Rp ' + price.toLocaleString('id-ID') + ' / ' + (type === 'satuan' ? 'pcs' : 'kg');
    }
}

function updateUI() {
    const opt = pkg.options[pkg.selectedIndex];
    if (!opt || !opt.value) {
        wWrap.style.display = 'block';
        qWrap.style.display = 'none';
        info.classList.add('d-none');
        total.value = '—';
        return;
    }

    const type = opt.dataset.type;
    const days = opt.dataset.days;

    wWrap.style.display = type !== 'satuan' ? 'block' : 'none';
    qWrap.style.display = type === 'satuan'  ? 'block' : 'none';

    info.classList.remove('d-none');
    info.textContent = `Estimasi selesai dalam ${days} hari kerja setelah laundry dijemput.`;

    calc();
}

pkg.addEventListener('change', updateUI);
wInput.addEventListener('input', calc);
qInput.addEventListener('input', calc);

updateUI();
</script>
@endpush
