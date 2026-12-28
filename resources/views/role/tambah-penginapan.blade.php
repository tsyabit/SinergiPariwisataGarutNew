@extends('layouts.panel')

@section('title', 'Tambah Penginapan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold mb-0">Tambah Penginapan</h3>
            <a href="{{ route('pemilik-penginapan.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>

        <div class="card-panel p-4 p-md-5">
            <form method="POST" action="{{ route('penginapan.store') }}" enctype="multipart/form-data">
                @csrf
<div class="mb-3">
    <label for="jumlah_kamar_total">Jumlah Kamar Tersedia</label>
    <input class="form-control" type="number" name="jumlah_kamar_total" id="jumlah_kamar_total" min="1" max="10000" required value="{{ old('jumlah_kamar_total') }}">
</div>


                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Penginapan</label>
                    <input type="text" name="nama_penginapan" value="{{ old('nama_penginapan') }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Lokasi</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi') }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Harga Per Malam (Rp)</label>
                    <input type="number" name="harga_per_malam" value="{{ old('harga_per_malam') }}" min="0" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Fasilitas</label>
                    <textarea name="fasilitas" class="form-control" rows="2" placeholder="WiFi, parkir, sarapan, kolam air panas" required>{{ old('fasilitas') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4" required>{{ old('deskripsi') }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Foto Penginapan</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                    <div class="form-text">Format: JPG, PNG, WebP (maks. 2 MB).</div>
                </div>

                <button type="submit" class="btn btn-sipgar w-100 py-2 rounded-pill">
                    <i class="bi bi-save me-1"></i>Simpan Penginapan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
