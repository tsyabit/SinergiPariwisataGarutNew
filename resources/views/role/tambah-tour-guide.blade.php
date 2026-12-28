@extends('layouts.panel')

@section('title', 'Tambah Tour Guide')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold mb-0">Tambah Profil Tour Guide</h3>
            <a href="{{ route('tour-guide.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>

        <div class="card-panel p-4 p-md-5">
            <form method="POST" action="{{ route('tour-guide.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Guide</label>
                    <input type="text" name="nama_guide" value="{{ old('nama_guide') }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Bahasa</label>
                    <input type="text" name="bahasa" value="{{ old('bahasa') }}" class="form-control" placeholder="Indonesia, Sunda, Inggris" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kontak</label>
                        <input type="text" name="kontak" value="{{ old('kontak') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Harga Jasa / Orang (Rp)</label>
                        <input type="number" name="harga" value="{{ old('harga') }}" min="0" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Pengalaman</label>
                    <input type="text" name="pengalaman" value="{{ old('pengalaman') }}" class="form-control" placeholder="Contoh: 3 Tahun" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4" required>{{ old('deskripsi') }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Foto Profil</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*" required>
                    <div class="form-text">Format: JPG, PNG (maks. 2 MB).</div>
                </div>

                <button type="submit" class="btn btn-sipgar w-100 py-2 rounded-pill">
                    <i class="bi bi-save me-1"></i>Simpan Profil Guide
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
