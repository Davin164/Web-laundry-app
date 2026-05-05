@extends('layouts.admin')
@section('title', 'Users')
@section('page-title', 'Manajemen Users')

@section('content')
<div class="d-flex justify-content-end mb-2">
    <span class="text-muted small">Total: {{ $users->total() }} user</span>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Role</th>
                        <th>Booking</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                    <tr>
                        <td class="ps-3 text-muted small">{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $u->name }}</td>
                        <td class="small text-muted">{{ $u->email }}</td>
                        <td class="small">{{ $u->phone ?? '-' }}</td>
                        <td>
                            <span class="badge bg-{{ $u->role=='admin' ? 'danger' : 'primary' }}">
                                {{ ucfirst($u->role) }}
                            </span>
                        </td>
                        <td class="small">{{ $u->bookings_count }} booking</td>
                        <td>
                            <a href="{{ route('admin.users.show', $u) }}"
                               class="btn btn-sm btn-outline-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('admin.users.edit', $u) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if($u->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}"
                                  class="d-inline"
                                  onsubmit="return confirm('Hapus user {{ $u->name }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">Belum ada user</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection
