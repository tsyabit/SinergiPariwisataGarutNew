@extends('layouts.panel')

@section('title', 'Kelola Penginapan')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">
            {{ $isAdmin ? 'Semua Penginapan' : 'Penginapan Saya' }}
        </h2>
        <p class="text-secondary mb-0">
            {{ $isAdmin ? 'Pantau dan kelola seluruh penginapan dari semua mitra.' : 'Anda hanya mengelola penginapan milik akun mitra Anda.' }}
        </p>
    </div>
    <a href="{{ route('penginapan.create') }}" class="btn btn-sipgar rounded-pill px-4">
        <i class="bi bi-plus-lg me-1"></i> Tambah Penginapan
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card-panel p-3 h-100">
            <div class="stat-icon mb-2"><i class="bi bi-buildings"></i></div>
            <div class="fs-3 fw-bold">{{ $totalPenginapan }}</div>
            <div class="text-secondary small">{{ $isAdmin ? 'Total Penginapan' : 'Penginapan Anda' }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-panel p-3 h-100">
            <div class="stat-icon mb-2"><i class="bi bi-cash-coin"></i></div>
            <div class="fs-3 fw-bold text-sipgar">Rp {{ number_format($rataHarga, 0, ',', '.') }}</div>
            <div class="text-secondary small">Rata-rata / Malam</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-panel p-3 h-100 d-flex align-items-center">
            <form method="GET" action="{{ route('pemilik-penginapan.dashboard') }}" class="w-100 d-flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control rounded-pill" placeholder="Cari penginapan atau lokasi...">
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
                    <th>Penginapan</th>
                    <th>Lokasi</th>
                    @if($isAdmin)
                        <th>Pengelola</th>
                    @endif
                    <th>Harga / Malam</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penginapans as $penginapan)
                    @php
                        $img = $penginapan->gambar
                            ? (\Illuminate\Support\Str::startsWith($penginapan->gambar, 'http') ? $penginapan->gambar : asset($penginapan->gambar))
                            : null;
                    @endphp
                    <tr>
                        <td>
                            @if($img)
                                <img src="{{ $img }}" alt="{{ $penginapan->nama_penginapan }}" class="thumb-img">
                            @else
                                <div class="thumb-img d-flex align-items-center justify-content-center text-muted">
                                    <i class="bi bi-image"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $penginapan->nama_penginapan }}</div>
                            <div class="small text-secondary text-truncate" style="max-width:340px;">{{ $penginapan->fasilitas }}</div>
                        </td>
                        <td class="text-nowrap"><i class="bi bi-geo-alt text-sipgar me-1"></i>{{ $penginapan->lokasi }}</td>
                        @if($isAdmin)
                            <td class="small text-nowrap">
                                {{ $penginapan->wisatawan->nama ?? '-' }}
                            </td>
                        @endif
                        <td class="fw-semibold text-nowrap">Rp {{ number_format($penginapan->harga_per_malam, 0, ',', '.') }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('penginapan.edit', $penginapan->id) }}" class="btn btn-outline-sipgar btn-sm rounded-pill px-3">
                                <i class="bi bi-pencil me-1"></i>Edit
                            </a>
                            <form action="{{ route('penginapan.delete', $penginapan->id) }}" method="POST"
                                  class="d-inline" onsubmit="return confirm('Yakin ingin menghapus penginapan ini?')">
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
                            {{ $isAdmin ? 'Belum ada data penginapan.' : 'Anda belum memiliki penginapan. Klik "Tambah Penginapan" untuk mulai menambahkan.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
