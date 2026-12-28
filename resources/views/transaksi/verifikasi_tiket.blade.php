
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Tiket - SIPGAR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f2f8f4;">

<div class="container py-5">
    <div class="card border-0 shadow-sm rounded-4 mx-auto"
         style="max-width:550px;">

        <div class="card-body p-4 text-center">

            <div class="text-success mb-3" style="font-size:55px;">
                ✓
            </div>

            <h3 class="fw-bold text-success">
                TIKET VALID
            </h3>

            <p class="text-secondary">
                Tiket wisata terverifikasi dalam sistem SIPGAR.
            </p>

            <hr>

            <div class="text-start">
                <p>
                    <strong>Nama Wisatawan:</strong><br>
                    {{ $tiket->transaksi->wisatawan->nama ?? 'Wisatawan' }}
                </p>

                <p>
                    <strong>Destinasi:</strong><br>
                    {{ $tiket->nama_item }}
                </p>

                <p>
                    <strong>Kode Transaksi:</strong><br>
                    {{ $tiket->transaksi->kode_transaksi }}
                </p>

                <p>
                    <strong>Tanggal Kunjungan:</strong><br>
                    {{ \Carbon\Carbon::parse($tiket->tanggal_kunjungan)->format('d M Y') }}
                </p>

                <p>
                    <strong>Jumlah Tiket:</strong><br>
                    {{ $tiket->jumlah }} tiket
                </p>

                <p>
                    <strong>Status Pembayaran:</strong><br>
                    <span class="badge bg-success">Lunas</span>
                </p>
            </div>

            <hr>

            <small class="text-secondary">
                Sinergi Pariwisata Garut
            </small>

        </div>
    </div>
</div>

</body>
</html>
