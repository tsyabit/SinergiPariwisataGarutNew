<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mitra Pengelola | SIPGAR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body style="margin:0; background:#f4f8f5;">
<div class="container-fluid min-vh-100 p-0">
    <div class="row g-0 min-vh-100">
        <div class="col-lg-6 d-none d-lg-block position-relative">
            <img src="{{ asset('image/banner/register/papandayan.jpg') }}"
                 alt="Gunung Papandayan Garut"
                 style="width:100%; height:100%; min-height:100vh; object-fit:cover; filter:brightness(60%);">

            <div class="position-absolute top-50 start-0 translate-middle-y text-white px-5" style="max-width:560px;">
                <span class="badge bg-light text-success rounded-pill px-3 py-2 mb-3 fw-semibold">
                    Mitra Pengelola SIPGAR
                </span>
                <h1 class="fw-bold display-5">Kelola Layanan Wisata Anda</h1>
                <p class="fs-5 mt-3 opacity-90">
                    Daftarkan usaha destinasi wisata, penginapan, atau jasa tour guide Anda agar langsung tampil di aplikasi wisatawan.
                </p>
            </div>
        </div>

        <div class="col-lg-6 bg-white d-flex align-items-center justify-content-center p-4 py-5">
            <div style="width:100%; max-width:460px;">
                <div class="text-center mb-4">
                    <h2 class="fw-bold mb-1">Daftar Mitra Pengelola</h2>
                    <p class="text-muted small mb-0">Akun Admin dibuat oleh sistem &amp; akun Wisatawan mendaftar melalui aplikasi Flutter.</p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger small rounded-3">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.proses') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Lengkap</label>
                        <input type="text" name="nama" value="{{ old('nama') }}" class="form-control" placeholder="Nama lengkap atau pengelola" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@email.com" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">No. HP / WhatsApp</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp') }}" class="form-control" placeholder="08xxxxxxxxxx">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat usaha / domisili">{{ old('alamat') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Peran Mitra</label>
                        <select name="role" class="form-select" required>
                            <option value="">-- Pilih Peran Mitra --</option>
                            <option value="pemilik_wisata" {{ old('role') === 'pemilik_wisata' ? 'selected' : '' }}>Pemilik / Pengelola Wisata</option>
                            <option value="pemilik_penginapan" {{ old('role') === 'pemilik_penginapan' ? 'selected' : '' }}>Pemilik / Pengelola Penginapan</option>
                            <option value="tour_guide" {{ old('role') === 'tour_guide' ? 'selected' : '' }}>Tour Guide</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success w-100 py-2 rounded-pill fw-semibold"
                            style="background:#087443; border-color:#087443;">
                        Daftar Sebagai Mitra
                    </button>
                </form>

                <p class="mt-4 text-center small mb-0">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-success fw-bold text-decoration-none">Login Portal</a>
                </p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
