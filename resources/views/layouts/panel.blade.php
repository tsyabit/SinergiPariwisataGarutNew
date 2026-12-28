<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIPGAR Portal') | Sinergi Pariwisata Garut</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --sipgar-primary: #087443;
            --sipgar-dark: #065c35;
            --sipgar-soft: #e6f4ec;
            --sipgar-bg: #f4f8f5;
            --sipgar-ink: #1e2d24;
        }

        body {
            background: var(--sipgar-bg);
            color: var(--sipgar-ink);
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .sipgar-navbar {
            background: linear-gradient(90deg, #065c35, #087443);
            box-shadow: 0 4px 18px rgba(6, 92, 53, 0.16);
        }

        .sipgar-navbar .navbar-brand {
            font-weight: 800;
            letter-spacing: -0.2px;
        }

        .sipgar-navbar .nav-link {
            color: rgba(255, 255, 255, 0.88);
            font-weight: 500;
            border-radius: 999px;
            padding: 0.45rem 0.95rem !important;
            transition: background .15s ease, color .15s ease;
        }

        .sipgar-navbar .nav-link:hover,
        .sipgar-navbar .nav-link.active {
            background: rgba(255, 255, 255, 0.16);
            color: #fff;
        }

        .card-panel {
            background: #fff;
            border: 1px solid rgba(8, 116, 67, 0.08);
            border-radius: 18px;
            box-shadow: 0 6px 24px rgba(15, 42, 28, 0.05);
        }

        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            background: var(--sipgar-soft);
            color: var(--sipgar-primary);
        }

        .btn-sipgar {
            background: var(--sipgar-primary);
            border-color: var(--sipgar-primary);
            color: #fff;
            font-weight: 600;
        }

        .btn-sipgar:hover {
            background: var(--sipgar-dark);
            border-color: var(--sipgar-dark);
            color: #fff;
        }

        .btn-outline-sipgar {
            border-color: var(--sipgar-primary);
            color: var(--sipgar-primary);
            font-weight: 600;
        }

        .btn-outline-sipgar:hover {
            background: var(--sipgar-primary);
            color: #fff;
        }

        .text-sipgar {
            color: var(--sipgar-primary);
        }

        .table thead th {
            background: #edf6f0;
            color: #21402e;
            font-weight: 600;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            white-space: nowrap;
            border-bottom: none;
        }

        .table tbody td {
            vertical-align: middle;
            font-size: 0.9rem;
        }

        .thumb-img {
            width: 72px;
            height: 52px;
            object-fit: cover;
            border-radius: 10px;
            background: #e9ecef;
        }

        .badge-waiting { background: #fff3cd; color: #856404; }
        .badge-paid { background: #d1e7dd; color: #0f5132; }
        .badge-unpaid { background: #e9ecef; color: #495057; }
        .badge-role { background: rgba(255, 255, 255, 0.18); color: #fff; font-weight: 500; }

        .panel-footer {
            margin-top: auto;
            color: #6b7d72;
            font-size: 0.85rem;
        }
    </style>
    @stack('styles')
</head>
<body>

@php
    $role = session('user_role');
    $roleLabel = match ($role) {
        'admin' => 'Admin',
        'pemilik_wisata' => 'Pemilik Wisata',
        'pemilik_penginapan' => 'Pemilik Penginapan',
        'tour_guide' => 'Tour Guide',
        default => 'Portal',
    };
    $homeRoute = match ($role) {
        'admin' => route('admin.dashboard'),
        'pemilik_wisata' => route('pemilik-wisata.dashboard'),
        'pemilik_penginapan' => route('pemilik-penginapan.dashboard'),
        'tour_guide' => route('tour-guide.dashboard'),
        default => route('home'),
    };
@endphp

<nav class="navbar navbar-expand-lg navbar-dark sipgar-navbar py-3">
    <div class="container-xl">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ $homeRoute }}">
            <i class="bi bi-tree-fill"></i>
            <span>SIPGAR Portal</span>
            <span class="badge badge-role rounded-pill ms-1">{{ $roleLabel }}</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#panelNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="panelNav">
            <ul class="navbar-nav me-auto ms-lg-3 gap-lg-1">
                @if($role === 'admin')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}" href="{{ route('admin.transaksi.index') }}">
                            <i class="bi bi-receipt me-1"></i> Transaksi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('pemilik-wisata*') ? 'active' : '' }}" href="{{ route('pemilik-wisata.dashboard') }}">
                            <i class="bi bi-geo-alt me-1"></i> Wisata
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('pemilik-penginapan*') ? 'active' : '' }}" href="{{ route('pemilik-penginapan.dashboard') }}">
                            <i class="bi bi-buildings me-1"></i> Penginapan
                        </a>
                    </li>
                @elseif($role === 'pemilik_wisata')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pemilik-wisata.dashboard') ? 'active' : '' }}" href="{{ route('pemilik-wisata.dashboard') }}">
                            <i class="bi bi-geo-alt me-1"></i> Kelola Wisata
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('wisata.create') ? 'active' : '' }}" href="{{ route('wisata.create') }}">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Wisata
                        </a>
                    </li>
                @elseif($role === 'pemilik_penginapan')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pemilik-penginapan.dashboard') ? 'active' : '' }}" href="{{ route('pemilik-penginapan.dashboard') }}">
                            <i class="bi bi-buildings me-1"></i> Kelola Penginapan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('penginapan.create') ? 'active' : '' }}" href="{{ route('penginapan.create') }}">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Penginapan
                        </a>
                    </li>
                @elseif($role === 'tour_guide')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tour-guide.dashboard') ? 'active' : '' }}" href="{{ route('tour-guide.dashboard') }}">
                            <i class="bi bi-person-badge me-1"></i> Dashboard Guide
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tour-guide.create') ? 'active' : '' }}" href="{{ route('tour-guide.create') }}">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Profil
                        </a>
                    </li>
                @endif
            </ul>

            <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                <span class="text-white-50 small d-none d-md-inline">
                    <i class="bi bi-person-circle me-1 text-white"></i>
                    <span class="text-white fw-semibold">{{ session('user_nama') }}</span>
                </span>

                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm rounded-pill px-3 fw-semibold text-sipgar">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<main class="container-xl py-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-info-circle-fill me-2"></i>{{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4">
            <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle me-1"></i> Periksa kembali isian Anda:</div>
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="panel-footer text-center py-4">
    © {{ date('Y') }} Sinergi Pariwisata Garut (SIPGAR) · Portal Web Pengelola &amp; Admin
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
