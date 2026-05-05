@extends('layouts.admin')
@section('title', 'Buat Booking')
@section('page-title', 'Buat Booking Baru')

@section('content')
<div class="row justify-content-center">
<div class="col-md-8">
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        @if($errors->any())
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.bookings.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold small">User</label>
                <select name="user_id" class="form-select" required>
                    <option value="">-- Pilih User --</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ old('user_id')==$u->id ? 'selected' : '' }}>
                            {{ $u->name }} ({{ $u->email }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Paket Laundry</label>
                <select name="package_id" class="form-select" id="pkg" required>
                    <option value="">-- Pilih Paket --</option>
                    @foreach($packages as $p)
                        <option value="{{ $p->id }}"
                                data-type="{{ $p->type }}"
                                data-price="{{ $p->price }}"
                                {{ old('package_id')==$p->id ? 'selected' : '' }}>
                            {{ $p->name }} — Rp {{ number_format($p->price,0,',','.') }}
                            / {{ $p->type=='satuan' ? 'pcs' : 'kg' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-4" id="weight_wrap">
                    <label class="form-label fw-semibold small">Berat (kg)</label>
                    <input type="number" name="weight" id="weight"
                           class="form-control" step="0.1" min="0.1"
                           value="{{ old('weight') }}">
                </div>
                <div class="col-md-4" id="qty_wrap" style="display:none">
                    <label class="form-label fw-semibold small">Qty (pcs)</label>
                    <input type="number" name="quantity" id="qty"
                           class="form-control" min="1"
                           value="{{ old('quantity', 1) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Estimasi Total</label>
                    <input type="text" id="total_est" class="form-control fw-bold text-success"
                           readonly placeholder="—" style="background:#f8fafc">
                </div>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Alamat Jemput</label>
                    <input type="text" name="pickup_address" class="form-control"
                           value="{{ old('pickup_address') }}" placeholder="Alamat penjemputan">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Tanggal Jemput</label>
                    <input type="date" name="pickup_date" class="form-control"
                           value="{{ old('pickup_date') }}">
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold small">Catatan</label>
                <textarea name="notes" class="form-control" rows="2"
                          placeholder="Catatan khusus...">{{ old('notes') }}</textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">Buat Booking</button>
                <a href="{{ route('admin.bookings.index') }}"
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

function calc() {
    const opt   = pkg.options[pkg.selectedIndex];
    const price = parseFloat(opt.dataset.price) || 0;
    const type  = opt.dataset.type;
    if (!type) { total.value = ''; return; }
    const qty = type === 'satuan' ? (parseInt(qInput.value)||0) : (parseFloat(wInput.value)||0);
    total.value = qty > 0 ? 'Rp ' + (price * qty).toLocaleString('id-ID') : '—';
}

pkg.addEventListener('change', function () {
    const opt  = this.options[this.selectedIndex];
    const type = opt.dataset.type;
    wWrap.style.display = type && type !== 'satuan' ? 'block' : 'none';
    qWrap.style.display = type === 'satuan' ? 'block' : 'none';
    calc();
});
wInput.addEventListener('input', calc);
qInput.addEventListener('input', calc);
</script>
@endpush
