@extends('layouts.user')

@section('title', 'Edit Profil — Reng Laundry')

@section('content')
@php
    /** @var \App\Models\User $user */
    $user = Auth::user();
@endphp

<div class="row g-4">
    <div class="col-md-6 mx-auto">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold m-0 text-white"><i class="bi bi-person-gear me-2 text-info"></i>Pengaturan Akun</h5>
            <a href="{{ route('user.dashboard') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Section Foto Profil --}}
                    <div class="text-center mb-5">
                        <div class="position-relative d-inline-block">
                            @if($user && $user->avatar)
                                <img src="{{ asset('storage/' . $user->avatar) }}" class="rounded-circle border border-3 border-primary" style="width: 80px; height: 80px; object-fit: cover;">
                            @else
                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 80px; height: 80px; font-size: 1.5rem; font-weight: bold;">
                                    {{ $user ? strtoupper(substr($user->name, 0, 1)) : '?' }}
                                </div>
                            @endif
                        </div>
                        <div class="mt-3">
                            <label class="btn btn-sm btn-outline-info" style="font-size: 0.75rem; border-radius: 20px;">
                                <i class="bi bi-camera me-1"></i> Ganti Foto Profil
                                <input type="file" name="avatar" class="d-none">
                            </label>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3 text-info border-bottom border-secondary pb-2 small text-uppercase">Data Diri</h6>
                    <div class="mb-3">
                        <label class="small text-muted mb-1 text-white-50">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control text-white" value="{{ old('name', $user->name ?? '') }}">
                    </div>
                    <div class="mb-4">
                        <label class="small text-muted mb-1 text-white-50">Alamat Email</label>
                        <input type="email" name="email" class="form-control text-white" value="{{ old('email', $user->email ?? '') }}">
                    </div>

                    <h6 class="fw-bold mb-3 text-purple border-bottom border-secondary pb-2 mt-5 small text-uppercase">Keamanan</h6>
                    <p class="text-white-50" style="font-size: 0.7rem;">Kosongkan jika tidak ingin mengganti password.</p>

                    <div class="mb-3">
                        <label class="small text-white-50 mb-1">Password Saat Ini</label>
                        <input type="password" name="current_password" class="form-control text-white" placeholder="••••••••">
                    </div>
                    <div class="mb-3">
                        <label class="small text-white-50 mb-1">Password Baru</label>
                        <input type="password" name="new_password" class="form-control text-white" placeholder="Minimal 8 karakter">
                    </div>
                    <div class="mb-4 text-white-50">
                        <label class="small mb-1">Konfirmasi Password Baru</label>
                        <input type="password" name="new_password_confirmation" class="form-control text-white" placeholder="Ketik ulang password">
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 shadow-lg">
                        Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
