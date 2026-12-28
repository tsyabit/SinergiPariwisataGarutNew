@extends('layouts.panel')

@section('title', 'Kelola Destinasi Wisata')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">
            {{ $isAdmin ? 'Semua Destinasi Wisata' : 'Destinasi Wisata Saya' }}
        </h2>
        <p class="text-secondary mb-0">
            {{ $isAdmin ? 'Pantau dan kelola seluruh destinasi wisata dari semua mitra.' : 'Anda hanya mengelola destinasi wisata milik akun mitra Anda.' }}
        </p>
    </div>
    <a href="{{ route('wisata.create') }}" class="btn btn-sipgar rounded-pill px-4">
        <i class="bi bi-plus-lg me-1"></i> Tambah Wisata
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card-panel p-3 h-100">
            <div class="stat-icon mb-2"><i class="bi bi-geo-alt"></i></div>
            <div class="fs-3 fw-bold">{{ $totalWisata }}</div>
            <div class="text-secondary small">{{ $isAdmin ? 'Total Destinasi' : 'Destinasi Anda' }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-panel p-3 h-100">
            <div class="stat-icon mb-2"><i class="bi bi-ticket-perforated"></i></div>
            <div class="fs-3 fw-bold text-sipgar">Rp {{ number_format($rataHarga, 0, ',', '.') }}</div>
            <div class="text-secondary small">Rata-rata Harga Tiket</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-panel p-3 h-100 d-flex align-items-center">
            <form method="GET" action="{{ route('pemilik-wisata.dashboard') }}" class="w-100 d-flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control rounded-pill" placeholder="Cari wisata atau lokasi...">
                <button type="submit" class="btn btn-outline-sipgar rounded-pill px-3">Cari</button>
            </form>
        </div>
    </div>
</div>

<div class="card-panel p-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Destinasi</th>
                    <th>Lokasi</th>
                    @if($isAdmin)
                        <th>Pengelola</th>
                    @endif
                    <th>Harga Tiket</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($wisatas as $wisata)
                    @php
                        $img = $wisata->gambar
                            ? (\Illuminate\Support\Str::startsWith($wisata->gambar, 'http') ? $wisata->gambar : asset($wisata->gambar))
                            : null;
                    @endphp
                    <tr>
                        <td>
                            @if($img)
                                <img src="{{ $img }}" alt="{{ $wisata->nama_wisata }}" class="thumb-img">
                            @else
                                <div class="thumb-img d-flex align-items-center justify-content-center text-muted">
                                    <i class="bi bi-image"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $wisata->nama_wisata }}</div>
                            <div class="small text-secondary text-truncate" style="max-width:340px;">{{ $wisata->deskripsi }}</div>
                        </td>
                        <td class="text-nowrap"><i class="bi bi-geo-alt text-sipgar me-1"></i>{{ $wisata->lokasi }}</td>
                        @if($isAdmin)
                            <td class="small text-nowrap">
                                {{ $wisata->wisatawan->nama ?? '-' }}
                            </td>
                        @endif
                        <td class="fw-semibold text-nowrap">Rp {{ number_format($wisata->harga_tiket, 0, ',', '.') }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('wisata.edit', $wisata->id) }}" class="btn btn-outline-sipgar btn-sm rounded-pill px-3">
                                <i class="bi bi-pencil me-1"></i>Edit
                            </a>
                            <form action="{{ route('wisata.delete', $wisata->id) }}" method="POST"
                                  class="d-inline" onsubmit="return confirm('Yakin ingin menghapus destinasi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                    <i class="bi bi-trash me-1"></i>Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $isAdmin ? 6 : 5 }}" class="text-center text-secondary py-5">
                            {{ $isAdmin ? 'Belum ada data destinasi wisata.' : 'Anda belum memiliki destinasi wisata. Klik "Tambah Wisata" untuk mulai menambahkan.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
