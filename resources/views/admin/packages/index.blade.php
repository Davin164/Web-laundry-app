@extends('layouts.admin')
@section('title', 'Paket Laundry')
@section('page-title', 'Paket Laundry')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="text-muted small">Total: {{ $packages->total() }} paket</div>
    <a href="{{ route('admin.packages.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> Tambah Paket
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">#</th>
                        <th>Nama Paket</th>
                        <th>Tipe</th>
                        <th>Harga</th>
                        <th>Est. Selesai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($packages as $p)
                    <tr>
                        <td class="ps-3 text-muted small">{{ $loop->iteration }}</td>
                        <td>
                            <div class="fw-semibold">{{ $p->name }}</div>
                            @if($p->description)
                                <div class="text-muted small">
                                    {{ Str::limit($p->description, 55) }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-info text-dark small">{{ $p->getTypeLabel() }}</span>
                        </td>
                        <td class="fw-semibold">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                        <td class="small">{{ $p->estimated_days }} hari</td>
                        <td>
                            <span class="badge bg-{{ $p->is_active ? 'success' : 'secondary' }}">
                                {{ $p->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.packages.edit', $p) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.packages.destroy', $p) }}"
                                  class="d-inline"
                                  onsubmit="return confirm('Hapus paket {{ $p->name }}?')">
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
                            Belum ada paket. <a href="{{ route('admin.packages.create') }}">Tambah sekarang</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3">{{ $packages->links() }}</div>
@endsection
