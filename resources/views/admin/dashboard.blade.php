@extends('layouts.panel')

@section('title', 'Dashboard Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Dashboard Admin</h2>
        <p class="text-secondary mb-0">Ringkasan data pariwisata, transaksi wisatawan, dan verifikasi pembayaran.</p>
    </div>
    <a href="{{ route('admin.transaksi.index') }}" class="btn btn-sipgar rounded-pill px-4">
        <i class="bi bi-receipt me-2"></i>Kelola Transaksi
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card-panel p-3 h-100">
            <div class="stat-icon mb-2"><i class="bi bi-geo-alt"></i></div>
            <div class="fs-3 fw-bold">{{ $totalWisata }}</div>
            <div class="text-secondary small">Destinasi Wisata</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-panel p-3 h-100">
            <div class="stat-icon mb-2"><i class="bi bi-buildings"></i></div>
            <div class="fs-3 fw-bold">{{ $totalPenginapan }}</div>
            <div class="text-secondary small">Penginapan</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-panel p-3 h-100">
            <div class="stat-icon mb-2"><i class="bi bi-person-badge"></i></div>
            <div class="fs-3 fw-bold">{{ $totalGuide }}</div>
            <div class="text-secondary small">Tour Guide</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-panel p-3 h-100">
            <div class="stat-icon mb-2"><i class="bi bi-people"></i></div>
            <div class="fs-3 fw-bold">{{ $totalWisatawan }}</div>
            <div class="text-secondary small">Wisatawan Terdaftar</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card-panel p-4 h-100 text-white" style="background: linear-gradient(135deg, #065c35, #0a8f52);">
            <div class="small opacity-75">Total Pendapatan Terverifikasi</div>
            <h2 class="fw-bold mt-2 mb-1">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h2>
            <div class="small opacity-75">
                Gabungan transaksi tiket/penginapan ({{ $transaksiLunas }} lunas) &amp; booking tour guide ({{ $bookingGuideLunas }} lunas).
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="card-panel p-3 h-100 d-flex flex-column justify-content-center">
            <div class="text-secondary small">Transaksi</div>
            <div class="fs-3 fw-bold text-sipgar">{{ $totalTransaksi }}</div>
            <div class="small text-muted">Total</div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="card-panel p-3 h-100 d-flex flex-column justify-content-center">
            <div class="text-secondary small">Perlu Dicek</div>
            <div class="fs-3 fw-bold text-warning">{{ $transaksiPending }}</div>
            <div class="small text-muted">Menunggu konfirmasi</div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="card-panel p-3 h-100 d-flex flex-column justify-content-center">
            <div class="text-secondary small">Belum Bayar</div>
            <div class="fs-3 fw-bold text-secondary">{{ $transaksiBelumDibayar }}</div>
            <div class="small text-muted">Transaksi aktif</div>
        </div>
    </div>
</div>

<div class="card-panel p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h5 class="fw-bold mb-0">Transaksi Gabungan Terbaru</h5>
            <div class="small text-secondary">Pesanan tiket wisata dan penginapan dari aplikasi wisatawan.</div>
        </div>
        <a href="{{ route('admin.transaksi.index') }}" class="btn btn-outline-sipgar btn-sm rounded-pill px-3">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Wisatawan</th>
                    <th>Item</th>
                    <th>Total</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $transaksi)
                    <tr>
                        <td class="fw-semibold">{{ $transaksi->kode_transaksi }}</td>
                        <td>
                            {{ $transaksi->wisatawan->nama ?? 'Wisatawan #' . $transaksi->wisatawan_id }}
                            <div class="small text-secondary">{{ $transaksi->wisatawan->email ?? '-' }}</div>
                        </td>
                        <td>
                            @foreach($transaksi->detailTransaksis as $detail)
                                <div class="small">
                                    {{ $detail->nama_item }}
                                    <span class="text-muted">({{ ucfirst($detail->jenis_item) }} ×{{ $detail->jumlah }})</span>
                                </div>
                            @endforeach
                        </td>
                        <td class="fw-semibold text-nowrap">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                        <td class="text-nowrap small">{{ $transaksi->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            @if($transaksi->status_pembayaran === 'Lunas')
                                <span class="badge badge-paid rounded-pill px-3">Lunas</span>
                            @elseif($transaksi->status_pembayaran === 'Menunggu Konfirmasi')
                                <span class="badge badge-waiting rounded-pill px-3">Menunggu Konfirmasi</span>
                            @else
                                <span class="badge badge-unpaid rounded-pill px-3">Belum Dibayar</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-4">Belum ada transaksi gabungan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card-panel p-4 mb-4">
    <div class="mb-3">
        <h5 class="fw-bold mb-0">Booking Tour Guide</h5>
        <div class="small text-secondary">Verifikasi bukti pembayaran dan pantau status layanan pemandu wisata.</div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Pemesan</th>
                    <th>Tour Guide</th>
                    <th>Jadwal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Bukti</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookingTourGuides as $booking)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $booking->nama_pemesan }}</div>
                            <div class="small text-secondary">{{ $booking->email }}</div>
                        </td>
                        <td>{{ $booking->tourGuide->nama_guide ?? 'Tour Guide' }}</td>
                        <td class="text-nowrap small">
                            {{ $booking->tanggal_booking?->format('d M Y') }}
                            <div class="text-muted">{{ $booking->jumlah_orang }} orang</div>
                        </td>
                        <td class="fw-semibold text-nowrap">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
                        <td>
                            @if($booking->status_pembayaran === 'Lunas')
                                <span class="badge badge-paid rounded-pill px-3">{{ $booking->status }}</span>
                            @elseif($booking->status_pembayaran === 'Menunggu Konfirmasi')
                                <span class="badge badge-waiting rounded-pill px-3">Menunggu Konfirmasi</span>
                            @else
                                <span class="badge badge-unpaid rounded-pill px-3">{{ $booking->status_pembayaran }}</span>
                            @endif
                        </td>
                        <td>
                            @if($booking->bukti_pembayaran)
                                <a href="{{ asset('bukti_tour_guide/' . $booking->bukti_pembayaran) }}"
                                   target="_blank" class="btn btn-outline-sipgar btn-sm rounded-pill">
                                    <i class="bi bi-image me-1"></i>Lihat
                                </a>
                            @else
                                <span class="text-secondary small">Belum ada</span>
                            @endif
                        </td>
                        <td>
                            @if($booking->status_pembayaran === 'Menunggu Konfirmasi' && $booking->bukti_pembayaran)
                                <form method="POST" action="{{ route('admin.tour-guide.konfirmasi', $booking->id) }}"
                                      onsubmit="return confirm('Konfirmasi pembayaran Tour Guide ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sipgar btn-sm rounded-pill px-3">
                                        Konfirmasi
                                    </button>
                                </form>
                            @elseif($booking->status_pembayaran === 'Lunas')
                                <span class="text-success small fw-semibold"><i class="bi bi-check-circle-fill me-1"></i>Terkonfirmasi</span>
                            @else
                                <span class="text-muted small">Menunggu bukti</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-secondary py-4">Belum ada booking Tour Guide.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($totalPesananLama > 0)
    <div class="alert alert-info rounded-4 border-0 shadow-sm small mb-0">
        <i class="bi bi-info-circle me-2"></i>
        Terdapat <strong>{{ $totalPesananLama }}</strong> data pemesanan dari sistem lama yang tetap tersimpan dengan aman.
    </div>
@endif
@endsection
