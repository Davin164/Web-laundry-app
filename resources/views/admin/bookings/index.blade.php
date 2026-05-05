@extends('layouts.admin')
@section('title', 'Booking')
@section('page-title', 'Manajemen Booking')

@section('content')
{{-- Filter --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Cari kode booking / nama user..."
                       value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach($statuses as $s)
                        <option value="{{ $s }}" {{ request('status')==$s ? 'selected' : '' }}>
                            {{ \App\Models\Booking::$statusLabels[$s]['label'] }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary btn-sm w-100">Filter</button>
            </div>
            <div class="col-md-1">
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary btn-sm w-100">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-2">
    <div class="text-muted small">Total: {{ $bookings->total() }} booking</div>
    <a href="{{ route('admin.bookings.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> Buat Booking
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Kode</th>
                        <th>User</th>
                        <th>Paket</th>
                        <th>Total</th>
                        <th>Tgl Booking</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $b)
                    <tr>
                        <td class="ps-3">
                            <span class="fw-semibold small">{{ $b->booking_code }}</span>
                        </td>
                        <td class="small">{{ $b->user->name }}</td>
                        <td class="small">{{ $b->package->name }}</td>
                        {{-- Baris ke-58: Ganti menjadi seperti ini --}}
                        <td class="small fw-semibold">
                            Rp {{ number_format($b->calculateTotalPrice(), 0, ',', '.') }}
                            @if($b->weight)
                                <div class="text-muted" style="font-size: 10px;">({{ $b->weight }} kg)</div>
                            @endif
                        </td>
                        <td class="small">{{ $b->created_at->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge bg-{{ $b->getStatusColor() }} small">
                                {{ $b->getStatusLabel() }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.bookings.show', $b) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.bookings.destroy', $b) }}"
                                  class="d-inline"
                                  onsubmit="return confirm('Hapus booking {{ $b->booking_code }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            Tidak ada booking ditemukan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3">{{ $bookings->links() }}</div>
@endsection
