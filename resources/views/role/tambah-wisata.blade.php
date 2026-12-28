@extends('layouts.panel')

@section('title', 'Tambah Destinasi Wisata')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold mb-0">Tambah Destinasi Wisata</h3>
            <a href="{{ route('pemilik-wisata.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>

        <div class="card-panel p-4 p-md-5">
            <form method="POST" action="{{ route('wisata.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Wisata</label>
                    <input type="text" name="nama_wisata" value="{{ old('nama_wisata') }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Lokasi</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi') }}" class="form-control" placeholder="Contoh: Cisurupan, Garut" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Harga Tiket (Rp)</label>
                    <input type="number" name="harga_tiket" value="{{ old('harga_tiket') }}" min="0" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4" required>{{ old('deskripsi') }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Foto Destinasi</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                    <div class="form-text">Format: JPG, PNG, WebP (maks. 2 MB).</div>
                </div>

                <button type="submit" class="btn btn-sipgar w-100 py-2 rounded-pill">
                    <i class="bi bi-save me-1"></i>Simpan Destinasi
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
