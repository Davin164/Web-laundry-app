@extends('layouts.admin')
@section('title', 'Detail User')
@section('page-title', 'Detail User')

@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body p-4">
                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center mx-auto mb-3"
                     style="width:80px;height:80px">
                    <i class="bi bi-person-fill text-white fs-2"></i>
                </div>
                <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                <span class="badge bg-{{ $user->role=='admin'?'danger':'primary' }} mb-3">
                    {{ ucfirst($user->role) }}
                </span>
                <div class="text-start small">
                    <div class="mb-2">
                        <i class="bi bi-envelope text-muted me-2"></i>{{ $user->email }}
                    </div>
                    <div class="mb-2">
                        <i class="bi bi-phone text-muted me-2"></i>{{ $user->phone ?? '-' }}
                    </div>
                    <div>
                        <i class="bi bi-geo-alt text-muted me-2"></i>{{ $user->address ?? '-' }}
                    </div>
                </div>
                <hr>
                <div class="text-muted small">Bergabung {{ $user->created_at->format('d M Y') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-semibold">Riwayat Booking</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Kode</th>
                            <th>Paket</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Tgl</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($user->bookings as $b)
                        <tr>
                            <td class="ps-3">
                                <a href="{{ route('admin.bookings.show', $b) }}"
                                   class="text-decoration-none fw-semibold small">
                                    {{ $b->booking_code }}
                                </a>
                            </td>
                            <td class="small">{{ $b->package->name }}</td>
                            <td class="small">Rp {{ number_format($b->total_price, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-{{ $b->getStatusColor() }} small">
                                    {{ $b->getStatusLabel() }}
                                </span>
                            </td>
                            <td class="small">{{ $b->created_at->format('d/m/Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Belum ada booking
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="mt-3">
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">
        ← Kembali
    </a>
</div>
@endsection
