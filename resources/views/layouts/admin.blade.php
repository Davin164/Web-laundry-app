<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — LaundryKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --sidebar-width: 250px; }
        body { background: #f4f6fb; font-family: 'Segoe UI', sans-serif; }
        .sidebar {
            width: var(--sidebar-width); height: 100vh; position: fixed;
            top: 0; left: 0; background: #1e293b; color: #fff;
            z-index: 100; overflow-y: auto; display: flex; flex-direction: column;
        }
        .sidebar .brand {
            padding: 1.4rem 1.2rem; font-size: 1.25rem; font-weight: 800;
            border-bottom: 1px solid rgba(255,255,255,.08); letter-spacing: -.5px;
        }
        .sidebar .brand span { color: #60a5fa; }
        .sidebar .section-label {
            font-size: .68rem; text-transform: uppercase; letter-spacing: .1em;
            color: rgba(255,255,255,.3); padding: .9rem 1.2rem .3rem;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.65); padding: .55rem 1rem;
            border-radius: .45rem; margin: .1rem .6rem;
            transition: all .15s; font-size: .9rem;
        }
        .sidebar .nav-link i { margin-right: .55rem; }
        .sidebar .nav-link:hover { background: rgba(255,255,255,.08); color: #fff; }
        .sidebar .nav-link.active { background: #2563eb; color: #fff; }
        .sidebar-footer {
            margin-top: auto; padding: 1rem; border-top: 1px solid rgba(255,255,255,.08);
        }
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; }
        .topbar {
            background: #fff; padding: .85rem 1.5rem;
            box-shadow: 0 1px 4px rgba(0,0,0,.07);
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 50;
        }
        .page-body { padding: 1.5rem; }
        .stat-card {
            background: #fff; border-radius: .75rem; padding: 1.25rem;
            box-shadow: 0 1px 6px rgba(0,0,0,.06); border-left: 4px solid;
            height: 100%;
        }

        @media (max-width: 991.98px) {
    /* Gunakan .sidebar sesuai dengan class di HTML kamu */
    .sidebar {
        left: -250px; /* Sembunyikan sidebar ke kiri */
        transition: all 0.3s ease;
        z-index: 1001; /* Pastikan di atas topbar */
    }

    /* Class untuk memunculkan sidebar */
    .sidebar.active {
        left: 0 !important;
    }

    /* Buat konten utama memenuhi layar saat mobile */
    .main-content {
        margin-left: 0 !important;
        width: 100%;
    }
}
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand">🫧 Laundry<span>Ku</span></div>
    <nav class="nav flex-column mt-1">
        <div class="section-label">Utama</div>
        <a href="{{ route('admin.dashboard') }}"
           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="section-label">Manajemen</div>
        <a href="{{ route('admin.bookings.index') }}"
           class="nav-link {{ request()->routeIs('admin.bookings*') ? 'active' : '' }}">
            <i class="bi bi-calendar-check"></i> Booking
        </a>
        <a href="{{ route('admin.tracking.index') }}"
           class="nav-link {{ request()->routeIs('admin.tracking*') ? 'active' : '' }}">
            <i class="bi bi-geo-alt"></i> Tracking
        </a>
        <a href="{{ route('admin.packages.index') }}"
           class="nav-link {{ request()->routeIs('admin.packages*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Paket Laundry
        </a>
        <a href="{{ route('admin.users.index') }}"
           class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Users
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="d-flex align-items-center gap-2 mb-2">
            <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center"
                 style="width:36px;height:36px;min-width:36px">
                <i class="bi bi-person-fill text-white"></i>
            </div>
            <div>
                <div class="text-white fw-semibold" style="font-size:.82rem;line-height:1.2">
                    {{ auth()->user()->name }}
                </div>
                <div style="font-size:.72rem;color:rgba(255,255,255,.4)">Administrator</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-sm btn-outline-light w-100" style="font-size:.82rem">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>
</div>

<div class="main-content">
    <div class="topbar">
    <!-- Tambahkan tombol ini -->
    <button id="sidebarToggle" class="btn d-lg-none me-2 p-0 border-0">
        <i class="bi bi-list fs-4"></i>
    </button>
        <h6 class="mb-0 fw-semibold text-dark">@yield('page-title', 'Dashboard')</h6>
        <div class="d-flex align-items-center gap-3">
            <span class="badge bg-danger">Admin</span>
            <span class="text-muted small">{{ now()->isoFormat('D MMMM Y') }}</span>
        </div>
    </div>

    <div class="page-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show py-2" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const toggleBtn = document.getElementById('sidebarToggle');
        const sidebar = document.querySelector('.sidebar');
        const mainContent = document.querySelector('.main-content');

        if (toggleBtn && sidebar) {
            toggleBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                sidebar.classList.toggle('active');
            });
        }

        // Klik di area konten utama akan menutup sidebar (khusus mobile)
        if (mainContent) {
            mainContent.addEventListener('click', function() {
                if (window.innerWidth < 992) {
                    sidebar.classList.remove('active');
                }
            });
        }
    });
</script>
</body>
</html>
