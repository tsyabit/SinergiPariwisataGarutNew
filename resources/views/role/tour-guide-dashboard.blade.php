@extends('layouts.panel')

@section('title', 'Dashboard Tour Guide')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Dashboard Tour Guide</h2>
        <p class="text-secondary mb-0">Kelola profil pemandu wisata dan tindak lanjuti booking wisatawan.</p>
    </div>
    <a href="{{ route('tour-guide.create') }}" class="btn btn-sipgar rounded-pill px-4">
        <i class="bi bi-plus-lg me-1"></i> Tambah Profil Guide
    </a>
</div>

<h5 class="fw-bold mb-3">Profil Guide Anda</h5>
<div class="row g-3 mb-5">
    @forelse($guides as $guide)
        @php
            $foto = $guide->gambar
                ? (\Illuminate\Support\Str::startsWith($guide->gambar, 'http') ? $guide->gambar : asset($guide->gambar))
                : null;
        @endphp
        <div class="col-md-6 col-lg-4">
            <div class="card-panel overflow-hidden h-100 d-flex flex-column">
                @if($foto)
                    <img src="{{ $foto }}" alt="{{ $guide->nama_guide }}" style="height:200px; width:100%; object-fit:cover;">
                @endif
                <div class="p-4 flex-grow-1 d-flex flex-column">
                    <h5 class="fw-bold mb-1">{{ $guide->nama_guide }}</h5>
                    <div class="small text-secondary mb-1"><i class="bi bi-translate me-1"></i>{{ $guide->bahasa }}</div>
                    <div class="small text-secondary mb-2"><i class="bi bi-briefcase me-1"></i>{{ $guide->pengalaman }}</div>
                    <div class="fw-bold text-sipgar mb-3">Rp {{ number_format($guide->harga, 0, ',', '.') }} / orang</div>

                    <div class="mt-auto d-flex gap-2">
                        <a href="{{ route('tour-guide.edit', $guide->id) }}" class="btn btn-outline-sipgar btn-sm rounded-pill px-3 flex-grow-1">
                            Edit
                        </a>
                        <form action="{{ route('tourguide.delete', $guide->id) }}" method="POST"
                              onsubmit="return confirm('Yakin hapus profil guide ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card-panel p-4 text-center text-secondary">
                Belum ada profil guide. Klik <strong>Tambah Profil Guide</strong> untuk memulai.
            </div>
        </div>
    @endforelse
</div>

<h5 class="fw-bold mb-3">Booking Masuk</h5>
<div class="card-panel p-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Guide</th>
                    <th>Pemesan</th>
                    <th>Tanggal</th>
                    <th>Orang</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $b)
                    <tr>
                        <td class="fw-semibold">{{ $guideNames[$b->tour_guide_id] ?? '-' }}</td>
                        <td>
                            {{ $b->nama_pemesan }}
                            <div class="small text-secondary">{{ $b->email }}</div>
                        </td>
                        <td class="text-nowrap">{{ \Carbon\Carbon::parse($b->tanggal_booking)->format('d M Y') }}</td>
                        <td>{{ $b->jumlah_orang }}</td>
                        <td class="fw-semibold text-nowrap">Rp {{ number_format($b->total_harga, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge rounded-pill px-3 {{ in_array($b->status, ['Lunas', 'Selesai']) ? 'badge-paid' : ($b->status_pembayaran === 'Menunggu Konfirmasi' ? 'badge-waiting' : 'badge-unpaid') }}">
                                {{ $b->status }}
                            </span>
                        </td>
                        <td>
                            @if($b->status === 'Lunas')
                                <form method="POST" action="{{ route('tour-guide.booking.complete', $b->id) }}"
                                      onsubmit="return confirm('Tandai layanan ini sudah selesai?')">
                                    @csrf
                                    <button class="btn btn-sipgar btn-sm rounded-pill px-3">Tandai Selesai</button>
                                </form>
                            @elseif($b->status === 'Selesai' && $b->guideReview)
                                @php($prediction = $b->guideReview->latestSentimentPrediction)
                                <span class="badge text-bg-light border rounded-pill px-3">
                                    {{ $prediction ? 'Sentimen: ' . ucfirst($prediction->label) : 'Ulasan diterima' }}
                                </span>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-secondary py-4">Belum ada booking masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
