@extends('layouts.panel')

@section('title', 'Edit Penginapan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold mb-0">Edit Penginapan</h3>
            <a href="{{ route('pemilik-penginapan.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>

        <div class="card-panel p-4 p-md-5">
            <form method="POST" action="{{ route('penginapan.update', $penginapan->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold" for="jumlah_kamar_total">Jumlah Kamar Tersedia</label>
                    <input type="number" id="jumlah_kamar_total" name="jumlah_kamar_total"
                           value="{{ old('jumlah_kamar_total', $penginapan->jumlah_kamar_total) }}"
                           min="1" max="10000" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Penginapan</label>
                    <input type="text" name="nama_penginapan" value="{{ old('nama_penginapan', $penginapan->nama_penginapan) }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Lokasi</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi', $penginapan->lokasi) }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Harga Per Malam (Rp)</label>
                    <input type="number" name="harga_per_malam" value="{{ old('harga_per_malam', $penginapan->harga_per_malam) }}" min="0" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Fasilitas</label>
                    <textarea name="fasilitas" class="form-control" rows="2" required>{{ old('fasilitas', $penginapan->fasilitas) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4" required>{{ old('deskripsi', $penginapan->deskripsi) }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold d-block">Foto Penginapan</label>
                    @if($penginapan->gambar)
                        <img src="{{ \Illuminate\Support\Str::startsWith($penginapan->gambar, 'http') ? $penginapan->gambar : asset($penginapan->gambar) }}"
                             alt="{{ $penginapan->nama_penginapan }}" class="rounded-3 mb-2" style="height:120px; object-fit:cover;">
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
