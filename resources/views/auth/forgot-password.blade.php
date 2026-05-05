@extends('layouts.auth') {{-- Gunakan layout auth Anda --}}
@section('content')
<div class="card border-0 shadow-lg" style="background: #1e293b; border-radius: 15px;">
    <div class="card-body p-4">
        <h5 class="fw-bold text-white mb-2">Lupa Password? 🔑</h5>
        <p class="text-muted small mb-4">Masukkan email terdaftar Anda untuk menerima link reset password.</p>

        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="small text-white-50">Alamat Email</label>
                <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2">Kirim Link Reset</button>
            <div class="text-center mt-3">
                <a href="{{ route('login') }}" class="text-info small text-decoration-none">Kembali ke Login</a>
            </div>
        </form>
    </div>
</div>
@endsection
