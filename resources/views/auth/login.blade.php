<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — RengLaundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
            font-family: 'Segoe UI', sans-serif;
            background-image: url('{{ asset("assets/bg-laundry.jpeg") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }
        .login-card {
            background: #fff; border-radius: 1.25rem;
            box-shadow: 0 25px 60px rgba(0,0,0,.35);
            width: 100%; max-width: 420px; padding: 2.5rem;
        }
        .brand { font-size: 2rem; font-weight: 800; text-align: center; margin-bottom: .25rem; }
        .brand span { color: #2563eb; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="brand">🫧 Reng<span>Laundry</span></div>
    <p class="text-center text-muted small mb-4">Masuk ke akun Anda</p>

    @if($errors->any())
        <div class="alert alert-danger py-2 small">
            <i class="bi bi-exclamation-circle"></i> {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold small">Email</label>
            <input type="email" name="email" class="form-control"
                   value="{{ old('email') }}" placeholder="email@contoh.com" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold small">Password</label>
            <input type="password" name="password" class="form-control"
                   placeholder="••••••••" required>
        </div>
        <div class="mb-4 form-check">
            <input type="checkbox" class="form-check-input" name="remember" id="remember">
            <label class="form-check-label small" for="remember">Ingat saya</label>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
            Masuk
        </button>
    </form>

    <hr class="my-3">
    <p class="text-center text-muted small mb-0">
        Belum punya akun?
        <a href="{{ route('register') }}" class="fw-semibold">Daftar sekarang</a>
    </p>
</div>
</body>
</html>
