<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPGAR | Portal Pengelola &amp; Admin Pariwisata Garut</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f8f5;
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            color: #1e2d24;
        }
        .hero {
            min-height: 100vh;
            background:
                linear-gradient(120deg, rgba(6, 72, 42, 0.90), rgba(8, 116, 67, 0.72)),
                url("{{ asset('image/banner/login/Pantai-Santolo-Garut.jpg') }}") center/cover no-repeat;
            color: #fff;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 20px;
        }
    </style>
</head>
<body>
<div class="hero d-flex flex-column">
    <nav class="navbar navbar-dark py-4">
        <div class="container-xl">
            <span class="navbar-brand fw-bold fs-4">
                <i class="bi bi-tree-fill me-2"></i>SIPGAR
            </span>
            <div class="d-flex gap-2">
                <a href="{{ route('login') }}" class="btn btn-light rounded-pill px-4 fw-semibold text-success">Login Portal</a>
                <a href="{{ route('register') }}" class="btn btn-outline-light rounded-pill px-4">Daftar Mitra</a>
            </div>
        </div>
    </nav>

    <div class="container-xl my-auto py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge bg-light text-success rounded-pill px-3 py-2 mb-3 fw-semibold">
                    Sinergi Pariwisata Garut
                </span>
                <h1 class="display-4 fw-bold mb-3">
                    Portal Web Pengelola &amp; Admin Pariwisata
                </h1>
                <p class="lead opacity-90 mb-4">
                    Kelola destinasi wisata, penginapan, profil tour guide, konfirmasi pembayaran,
                    dan pantau transaksi wisatawan secara terpusat.
                </p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('login') }}" class="btn btn-light btn-lg rounded-pill px-5 fw-bold text-success">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Portal
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg rounded-pill px-4">
                        Daftar Sebagai Mitra
                    </a>
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="glass-card p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-layers me-2"></i>Pembagian Sistem</h5>

                    <div class="d-flex gap-3 mb-3">
                        <i class="bi bi-laptop fs-3"></i>
                        <div>
                            <div class="fw-semibold">Web Laravel (Portal Ini)</div>
                            <div class="small opacity-75">Admin, Pemilik Wisata, Pemilik Penginapan, dan Tour Guide.</div>
                        </div>
                    </div>

                    <div class="d-flex gap-3 mb-3">
                        <i class="bi bi-phone fs-3"></i>
                        <div>
                            <div class="fw-semibold">Aplikasi Mobile Flutter</div>
                            <div class="small opacity-75">Khusus Wisatawan: jelajahi Garut, keranjang, checkout, booking guide, e-tiket QR, dan ulasan.</div>
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <i class="bi bi-qr-code-scan fs-3"></i>
                        <div>
                            <div class="fw-semibold">Verifikasi E-Tiket Terintegrasi</div>
                            <div class="small opacity-75">Scan QR Code dari aplikasi wisatawan untuk memvalidasi tiket secara instan.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center small opacity-75 py-4">
        © {{ date('Y') }} Sinergi Pariwisata Garut · Smart Tourism Platform
    </footer>
</div>
</body>
</html>
