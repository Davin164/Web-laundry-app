<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi — RengLaundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
            font-family: 'Segoe UI', sans-serif; padding: 2rem 0;
            background-image: url('{{ asset("assets/bg-laundry.jpeg") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }
        .register-card {
            background: #fff; border-radius: 1.25rem;
            box-shadow: 0 25px 60px rgba(0,0,0,.35);
            width: 100%; max-width: 460px; padding: 2.5rem;
        }
        .brand { font-size: 2rem; font-weight: 800; text-align: center; margin-bottom: .25rem; }
        .brand span { color: #2563eb; }
    </style>
</head>
<body>
<div class="register-card">
    <div class="brand">🫧 Reng<span>Laundry</span></div>
    <p class="text-center text-muted small mb-4">Buat akun baru</p>

    @if($errors->any())
        <div class="alert alert-danger py-2 small">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold small">Nama Lengkap</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name') }}" placeholder="Nama lengkap Anda" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold small">Email</label>
            <input type="email" name="email" class="form-control"
                   value="{{ old('email') }}" placeholder="email@contoh.com" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold small">No. Telepon</label>
            <input type="text" name="phone" class="form-control"
                   value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold small">Alamat</label>
            <textarea name="address" class="form-control" rows="2"
                      placeholder="Alamat lengkap Anda" required>{{ old('address') }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold small">Password</label>
            <input type="password" name="password" class="form-control"
                   placeholder="Minimal 8 karakter" required>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold small">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control"
                   placeholder="Ulangi password" required>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
            Daftar Sekarang
        </button>
    </form>

    <hr class="my-3">
    <p class="text-center text-muted small mb-0">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="fw-semibold">Masuk di sini</a>
    </p>
</div>
</body>
</html>
