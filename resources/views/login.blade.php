<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Portal Pengelola &amp; Admin | SIPGAR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body style="margin:0; background:#f4f8f5;">
<div class="container-fluid min-vh-100 p-0">
    <div class="row g-0 min-vh-100">
        <div class="col-lg-7 d-none d-lg-block position-relative">
            <img src="{{ asset('image/banner/login/Pantai-Santolo-Garut.jpg') }}"
                 alt="Pantai Santolo Garut"
                 style="width:100%; height:100vh; object-fit:cover; filter:brightness(60%);">

            <div class="position-absolute top-50 start-0 translate-middle-y text-white px-5" style="max-width:650px;">
                <span class="badge bg-light text-success rounded-pill px-3 py-2 mb-3 fw-semibold">
                    Portal Web SIPGAR
                </span>
                <h1 class="fw-bold display-5">Sinergi Pariwisata Garut</h1>
                <p class="fs-5 mt-3 opacity-90">
                    Portal khusus Admin, Pemilik Wisata, Pemilik Penginapan, dan Tour Guide.
                    Wisatawan dapat memesan layanan melalui aplikasi mobile SIPGAR.
                </p>
            </div>
        </div>

        <div class="col-lg-5 bg-white d-flex align-items-center justify-content-center p-4">
            <div style="width:100%; max-width:420px;">
                <div class="mb-4">
                    <a href="{{ route('home') }}" class="text-decoration-none text-success fw-semibold small">
                        <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
                    </a>
                </div>

                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-4 mb-3"
                         style="width:58px; height:58px; background:#e6f4ec; color:#087443; font-size:28px;">
                        <i class="bi bi-tree-fill"></i>
                    </div>
                    <h2 class="fw-bold mb-1">Login Portal</h2>
                    <p class="text-muted small mb-0">Masuk sebagai Pengelola atau Admin</p>
                </div>

                @if(session('success'))
                    <div class="alert alert-success small rounded-3">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger small rounded-3">{{ session('error') }}</div>
                @endif

                <form method="POST" action="{{ route('login.proses') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="form-control form-control-lg" placeholder="nama@email.com" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Password</label>
                        <input type="password" name="password"
                               class="form-control form-control-lg" placeholder="Masukkan password" required>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill fw-semibold"
                            style="background:#087443; border-color:#087443;">
                        Masuk
                    </button>
                </form>

                <div class="alert alert-light border rounded-3 mt-4 small text-muted">
                    <i class="bi bi-phone text-success me-1"></i>
                    <strong>Wisatawan?</strong> Silakan login melalui aplikasi mobile <strong>SIPGAR</strong>.
                </div>

                <p class="text-center mt-4 mb-0 small">
                    Ingin bergabung sebagai mitra pengelola?
                    <a href="{{ route('register') }}" class="text-success fw-bold text-decoration-none">Daftar Mitra</a>
                </p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
