@extends('layouts.panel')

@section('title', 'Kelola Transaksi')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Kelola Transaksi Gabungan</h2>
        <p class="text-secondary mb-0">Periksa detail tiket &amp; penginapan serta konfirmasi bukti pembayaran wisatawan.</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-sipgar rounded-pill px-4">
        <i class="bi bi-arrow-left me-1"></i> Dashboard
    </a>
</div>

<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('admin.transaksi.index') }}"
       class="btn btn-sm rounded-pill px-3 {{ !request('status') ? 'btn-sipgar' : 'btn-outline-secondary' }}">
        Semua ({{ $summary['total'] }})
    </a>
    <a href="{{ route('admin.transaksi.index', ['status' => 'Menunggu Konfirmasi']) }}"
       class="btn btn-sm rounded-pill px-3 {{ request('status') === 'Menunggu Konfirmasi' ? 'btn-warning' : 'btn-outline-warning' }}">
        Menunggu Konfirmasi ({{ $summary['pending'] }})
    </a>
    <a href="{{ route('admin.transaksi.index', ['status' => 'Lunas']) }}"
       class="btn btn-sm rounded-pill px-3 {{ request('status') === 'Lunas' ? 'btn-success' : 'btn-outline-success' }}">
        Lunas ({{ $summary['lunas'] }})
    </a>
    <a href="{{ route('admin.transaksi.index', ['status' => 'Belum Dibayar']) }}"
       class="btn btn-sm rounded-pill px-3 {{ request('status') === 'Belum Dibayar' ? 'btn-secondary' : 'btn-outline-secondary' }}">
        Belum Dibayar ({{ $summary['belum_dibayar'] }})
    </a>
</div>

@forelse($transaksis as $transaksi)
    <div class="card-panel p-4 mb-3">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <h5 class="fw-bold text-sipgar mb-1">{{ $transaksi->kode_transaksi }}</h5>
                <div class="small text-secondary">
                    <i class="bi bi-person me-1"></i>{{ $transaksi->wisatawan->nama ?? 'Wisatawan #' . $transaksi->wisatawan_id }}
                    @if($transaksi->wisatawan?->email)
                        · {{ $transaksi->wisatawan->email }}
                    @endif
                </div>
                <div class="small text-secondary">{{ $transaksi->created_at->format('d M Y, H:i') }}</div>
            </div>

            <div class="text-md-end">
                @if($transaksi->status_pembayaran === 'Lunas')
                    <span class="badge badge-paid rounded-pill px-3 py-2">Lunas</span>
                @elseif($transaksi->status_pembayaran === 'Menunggu Konfirmasi')
                    <span class="badge badge-waiting rounded-pill px-3 py-2">Menunggu Konfirmasi</span>
                @else
                    <span class="badge badge-unpaid rounded-pill px-3 py-2">Belum Dibayar</span>
                @endif
                <h5 class="fw-bold text-sipgar mt-2 mb-0">
                    Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                </h5>
            </div>
        </div>

        <hr>

        @foreach($transaksi->detailTransaksis as $detail)
            <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                <div>
                    <div class="fw-semibold">{{ $detail->nama_item }}</div>
                    <div class="small text-secondary">
                        @if($detail->jenis_item === 'tiket')
                            Tiket Wisata · {{ $detail->jumlah }} tiket
                            · Kunjungan: {{ $detail->tanggal_kunjungan?->format('d M Y') }}
                        @else
                            Penginapan · {{ $detail->jumlah_kamar }} kamar
                            · Check-in: {{ $detail->tanggal_checkin?->format('d M Y') }}
                            · Check-out: {{ $detail->tanggal_checkout?->format('d M Y') }}
                        @endif
                    </div>
                </div>
                <strong class="text-sipgar text-nowrap">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</strong>
            </div>
        @endforeach

        <hr>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                @if($transaksi->bukti_pembayaran)
                    <div class="small mb-2">
                        <strong>Metode:</strong> {{ $transaksi->metode_pembayaran ?? '-' }}
                    </div>
                    <a href="{{ asset('storage/' . $transaksi->bukti_pembayaran) }}"
                       target="_blank" class="btn btn-outline-sipgar btn-sm rounded-pill px-3">
                        <i class="bi bi-image me-1"></i>Lihat Bukti Pembayaran
                    </a>
                @else
                    <span class="text-secondary small">Belum ada bukti pembayaran.</span>
                @endif
            </div>

            @if($transaksi->status_pembayaran === 'Menunggu Konfirmasi' && $transaksi->bukti_pembayaran)
                <form action="{{ route('admin.transaksi.konfirmasi', $transaksi->id) }}" method="POST"
                      onsubmit="return confirm('Yakin ingin mengonfirmasi pembayaran transaksi ini?')">
                    @csrf
                    <button type="submit" class="btn btn-sipgar rounded-pill px-4">
                        <i class="bi bi-check-circle me-1"></i>Konfirmasi Pembayaran
                    </button>
                </form>
            @elseif($transaksi->status_pembayaran === 'Lunas')
                <span class="text-success fw-semibold small">
                    <i class="bi bi-check-circle-fill me-1"></i>Pembayaran terkonfirmasi
                </span>
            @endif
        </div>
    </div>
@empty
    <div class="card-panel text-center py-5">
        <i class="bi bi-receipt text-secondary" style="font-size:48px;"></i>
        <h5 class="fw-bold mt-3">Tidak Ada Transaksi</h5>
        <p class="text-secondary mb-0">Belum ada transaksi sesuai filter yang dipilih.</p>
    </div>
@endforelse
@endsection
