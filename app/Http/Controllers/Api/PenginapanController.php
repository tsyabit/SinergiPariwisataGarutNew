<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BookingPenginapan;
use App\Models\Penginapan;
use App\Services\UlasanKatalogService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class PenginapanController extends Controller
{
    public function ketersediaan(Request $request, int $id, \App\Services\KetersediaanKamarService $service)
    {
        $data = $request->validate([
            'tanggal_checkin' => 'required|date_format:Y-m-d|after_or_equal:today',
            'tanggal_checkout' => 'required|date_format:Y-m-d|after:tanggal_checkin',
            'jumlah_kamar' => 'required|integer|min:1|max:100',
        ]);

        return response()->json(['success' => true, 'data' => $service->periksa(
            Penginapan::findOrFail($id), $data['tanggal_checkin'], $data['tanggal_checkout'], $data['jumlah_kamar']
        )]);
    }

    public function rekomendasi(Request $request, \App\Services\RekomendasiKMeansService $service)
    {
        $data = $request->validate([
            'anggaran' => 'required|integer|min:1|max:1000000000',
            'fasilitas' => 'nullable|in:wifi,ac,kolam_renang,parkir,restoran',
        ]);
        $hasil = $service->rekomendasikan($data['anggaran'], $data['fasilitas'] ?? '');

        $ranked = collect($hasil['data']);
        $catalog = $this->queryKatalog()->whereKey($ranked->pluck('id'))->get()->keyBy('id');

        return response()->json([
            'success' => true,
            'data' => $ranked->filter(fn ($item) => $catalog->has($item->id))
                ->map(fn ($item) => $this->formatPenginapan($catalog[$item->id]))->values(),
            'model_aktif' => $hasil['modelAktif'],
            'message' => $hasil['pesan'],
        ]);
    }

    public function ulasan(int $id, UlasanKatalogService $service)
    {
        Penginapan::findOrFail($id);

        return response()->json($service->daftar('penginapan_reviews', 'penginapan_id', $id));
    }

    public function simpanUlasan(Request $request, int $id, UlasanKatalogService $service)
    {
        Penginapan::findOrFail($id);
        $data = $request->validate([
            'rating' => 'required|integer|between:1,5',
            'ulasan' => 'nullable|string|max:1000',
        ]);
        $owner = $request->user()->id;
        $verified = $service->punyaTransaksiLunas($owner, 'penginapan', $id)
            || BookingPenginapan::query()
                ->where('wisatawan_id', $owner)
                ->where('penginapan_id', $id)
                ->where('status_pembayaran', 'Lunas')
                ->whereNotIn('status', ['Dibatalkan', 'Batal', 'Ditolak'])
                ->exists();

        if (!$verified) {
            return response()->json([
                'success' => false,
                'message' => 'Rating hanya dapat dikirim setelah pesanan penginapan ini lunas.',
            ], 403);
        }

        $service->simpan('penginapan_reviews', 'penginapan_id', $id, $owner, $data);

        return response()->json(['success' => true, 'message' => 'Rating tersimpan.']);
    }

    public function index(Request $request)
    {
        $query = $this->queryKatalog();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereLike('nama_penginapan', "%{$search}%")
                    ->orWhereLike('lokasi', "%{$search}%")
                    ->orWhereLike('fasilitas', "%{$search}%");
            });
        }

        if ($request->harga === 'murah') {
            $query->where('harga_per_malam', '<=', 250000);
        } elseif ($request->harga === 'sedang') {
            $query->whereBetween('harga_per_malam', [250001, 500000]);
        } elseif ($request->harga === 'mahal') {
            $query->where('harga_per_malam', '>', 500000);
        }

        $perPage = min(max((int) $request->input('per_page', 10), 1), 50);
        $penginapans = $query->latest()->paginate($perPage);

        $penginapans->getCollection()->transform(fn ($p) => $this->formatPenginapan($p));

        return response()->json([
            'success' => true,
            'message' => 'Daftar penginapan berhasil diambil.',
            'data' => $penginapans,
        ]);
    }

    public function show($id)
    {
        $penginapan = $this->queryKatalog()->find($id);

        if (!$penginapan) {
            return response()->json([
                'success' => false,
                'message' => 'Penginapan tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail penginapan berhasil diambil.',
            'data' => array_merge($this->formatPenginapan($penginapan), [
                'created_at' => $penginapan->created_at,
                'updated_at' => $penginapan->updated_at,
            ]),
        ]);
    }

    private function queryKatalog(): Builder
    {
        return app(UlasanKatalogService::class)->ringkasan(Penginapan::query(), 'penginapan_reviews', 'penginapan_id');
    }

    private function formatPenginapan(Penginapan $penginapan): array
    {
        return [
            'id' => $penginapan->id,
            'nama_penginapan' => $penginapan->nama_penginapan,
            'lokasi' => $penginapan->lokasi,
            'harga_per_malam' => (int) $penginapan->harga_per_malam,
            'fasilitas' => $penginapan->fasilitas,
            'jumlah_ulasan' => (int) ($penginapan->jumlah_ulasan ?? 0),
            'rata_rata_rating' => round((float) ($penginapan->rata_rata_rating ?? 0), 1),
            'gambar' => \App\Support\CatalogImage::url($penginapan->gambar),
            'deskripsi' => $penginapan->deskripsi,
        ];
    }
}
