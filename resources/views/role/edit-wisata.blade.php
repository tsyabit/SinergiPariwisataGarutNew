@extends('layouts.panel')

@section('title', 'Edit Destinasi Wisata')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold mb-0">Edit Destinasi Wisata</h3>
            <a href="{{ route('pemilik-wisata.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>

        <div class="card-panel p-4 p-md-5">
            <form method="POST" action="{{ route('wisata.update', $wisata->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Wisata</label>
                    <input type="text" name="nama_wisata" value="{{ old('nama_wisata', $wisata->nama_wisata) }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Lokasi</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi', $wisata->lokasi) }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Harga Tiket (Rp)</label>
                    <input type="number" name="harga_tiket" value="{{ old('harga_tiket', $wisata->harga_tiket) }}" min="0" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4" required>{{ old('deskripsi', $wisata->deskripsi) }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold d-block">Foto Destinasi</label>
                    @if($wisata->gambar)
                        <img src="{{ \Illuminate\Support\Str::startsWith($wisata->gambar, 'http') ? $wisata->gambar : asset($wisata->gambar) }}"
                             alt="{{ $wisata->nama_wisata }}" class="rounded-3 mb-2" style="height:120px; object-fit:cover;">
                    @endif
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                    <div class="form-text">Kosongkan jika tidak ingin mengganti gambar.</div>
                </div>

                <button type="submit" class="btn btn-sipgar w-100 py-2 rounded-pill">
                    <i class="bi bi-check2-circle me-1"></i>Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
