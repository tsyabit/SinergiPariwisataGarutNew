@extends('layouts.panel')

@section('title', 'Edit Profil Tour Guide')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold mb-0">Edit Profil Tour Guide</h3>
            <a href="{{ route('tour-guide.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>

        <div class="card-panel p-4 p-md-5">
            <form action="{{ route('tourguide.update', $guide->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Guide</label>
                    <input type="text" name="nama_guide" class="form-control" value="{{ old('nama_guide', $guide->nama_guide) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Bahasa</label>
                    <input type="text" name="bahasa" class="form-control" value="{{ old('bahasa', $guide->bahasa) }}" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kontak</label>
                        <input type="text" name="kontak" class="form-control" value="{{ old('kontak', $guide->kontak) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Harga Jasa / Orang (Rp)</label>
                        <input type="number" name="harga" class="form-control" min="0" value="{{ old('harga', $guide->harga) }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Pengalaman</label>
                    <input type="text" name="pengalaman" class="form-control" value="{{ old('pengalaman', $guide->pengalaman) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" rows="4" class="form-control" required>{{ old('deskripsi', $guide->deskripsi) }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold d-block">Foto Saat Ini</label>
                    @if($guide->gambar)
                        <img src="{{ \Illuminate\Support\Str::startsWith($guide->gambar, 'http') ? $guide->gambar : asset($guide->gambar) }}"
                             alt="Foto guide" class="rounded-3 mb-2" style="height:120px; object-fit:cover;">
                    @endif
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                    <div class="form-text">Kosongkan jika tidak ingin mengganti foto.</div>
                </div>

                <button type="submit" class="btn btn-sipgar w-100 py-2 rounded-pill">
                    <i class="bi bi-check2-circle me-1"></i>Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
