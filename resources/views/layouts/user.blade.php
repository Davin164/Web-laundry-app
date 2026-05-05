<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Reng Laundry')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-bg: #0f172a;
            --accent-purple: #8b5cf6;
            --accent-blue: #3b82f6;
            --surface: #1e293b;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }

        body {
            background: var(--primary-bg);
            color: var(--text-main);
            font-family: 'Inter', 'Segoe UI', sans-serif;
            min-height: 100vh;
            font-size: 0.9rem; /* Mengecilkan font dasar */
        }

        /* Navbar Lebih Ramping */
        .navbar {
            background: rgba(15, 23, 42, 0.9) !important;
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255,255,255,0.08);
            padding: 0.5rem 0; /* Padding navbar dikurangi */
        }

        .navbar-brand { font-weight: 800; font-size: 1.2rem; color: #fff !important; }
        .navbar-brand span {
            background: linear-gradient(to right, var(--accent-purple), var(--accent-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-link {
            color: rgba(255,255,255,0.7) !important;
            transition: 0.3s;
            font-size: 0.85rem; /* Font menu lebih kecil */
            padding: 0.5rem 0.8rem !important;
        }
        .nav-link:hover, .nav-link.active { color: var(--accent-blue) !important; }

        /* Card & UI Elements */
        .card {
            background: var(--surface);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 15px; /* Radius lebih kecil */
            color: var(--text-main);
        }

        .card-header {
            background: rgba(255, 255, 255, 0.03) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
            font-size: 0.85rem;
            padding: 0.75rem 1rem;
        }

        /* Tabel & Form Ramping */
        .table { font-size: 0.85rem; }
        .form-control, .form-select {
            background-color: rgba(15, 23, 42, 0.5) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: white !important;
            border-radius: 8px;
            font-size: 0.85rem;
            padding: 0.5rem 0.75rem;
        }

        .btn { font-size: 0.85rem; border-radius: 8px; padding: 0.5rem 1rem; }
        .btn-primary {
            background: linear-gradient(135deg, var(--accent-purple), var(--accent-blue));
            border: none;
            font-weight: 600;
        }

        /* Dropdown Akun Lebih Padat */
        .dropdown-menu {
            min-width: 180px;
            padding: 0.5rem 0;
            margin-top: 8px;
        }
        .dropdown-item { font-size: 0.8rem; padding: 0.4rem 1rem; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('user.dashboard') }}">🫧 Reng <span>Laundry</span></a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navUser">
            <span class="navbar-toggler-icon" style="font-size: 0.8rem;"></span>
        </button>

        <div class="collapse navbar-collapse" id="navUser">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}" href="{{ route('user.dashboard') }}">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('user.bookings.create') ? 'active' : '' }}" href="{{ route('user.bookings.create') }}">Booking Baru</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('user.bookings.index') ? 'active' : '' }}" href="{{ route('user.bookings.index') }}">Pesanan Saya</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('user.tracking*') ? 'active' : '' }}" href="{{ route('user.tracking.index') }}">Tracking</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('user.testimoni*') ? 'active' : '' }}" href="{{ route('user.testimoni.index') }}">Testimoni</a></li>
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center text-white" href="#" data-bs-toggle="dropdown" style="font-size: 0.85rem;">
                        @if(auth()->user()->avatar)
                            <div class="me-2" style="width: 30px; height: 30px; overflow: hidden; border-radius: 50%; border: 2px solid var(--accent-blue);">
                                <img src="{{ asset('storage/' . auth()->user()->avatar) }}"
                                    style="width: 100%; height: 100%; object-fit: cover; display: block;">
                            </div>
                        @else
                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px; font-size: 0.75rem; font-weight: bold;">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif

                        <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end bg-dark border-secondary shadow-lg">
                        <li class="px-3 py-2">
                            <div style="font-size: 0.7rem; color: var(--text-muted);">Email</div>
                            <div style="font-size: 0.75rem; font-weight: bold; color: white; word-break: break-all;">{{ auth()->user()->email }}</div>
                        </li>
                        <li><hr class="dropdown-divider border-secondary my-1"></li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center text-white" href="{{ route('user.profile.edit') }}">
                                <i class="bi bi-person-gear me-2 text-info"></i> Edit Profil
                            </a>
                        </li>
                        <li><hr class="dropdown-divider border-secondary my-1"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item text-danger d-flex align-items-center">
                                    <i class="bi bi-box-arrow-right me-2"></i> Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-3">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
