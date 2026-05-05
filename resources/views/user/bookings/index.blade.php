@extends('layouts.user')
@section('title', 'Pesanan Saya')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">Pesanan Saya</h5>
    <a href="{{ route('user.bookings.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> Booking Baru
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Kode</th>
                        <th>Paket</th>
                        <th>Total</th>
                        <th>Est. Selesai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $b)
                    <tr>
                        <td class="ps-3 fw-semibold small">{{ $b->booking_code }}</td>
                        <td class="small">{{ $b->package->name }}</td>
                        <td class="small fw-semibold">
                            Rp {{ number_format($b->total_price, 0, ',', '.') }}
                        </td>
                        <td class="small">
                            {{ $b->estimated_finish?->format('d M Y') ?? '-' }}
                        </td>
                        <td>
                            <span class="badge bg-{{ $b->getStatusColor() }} small">
                                {{ $b->getStatusLabel() }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('user.bookings.show', $b) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if($b->status === 'pending')
                            <form method="POST" action="{{ route('user.bookings.destroy', $b) }}"
                                  class="d-inline"
                                  onsubmit="return confirm('Batalkan booking ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"
                                        title="Batalkan">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            Belum ada pesanan.
                            <a href="{{ route('user.bookings.create') }}">Buat booking sekarang</a>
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
