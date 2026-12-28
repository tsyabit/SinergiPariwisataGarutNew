<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Wisata;
use Illuminate\Database\Eloquent\Builder;
use App\Services\RekomendasiWisataService;
use Illuminate\Http\Request;
use App\Services\UlasanKatalogService;

class WisataController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->queryKatalog();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereLike('nama_wisata', "%{$search}%")
                    ->orWhereLike('lokasi', "%{$search}%")
                    ->orWhereLike('deskripsi', "%{$search}%");
            });
        }

        if ($request->harga === 'murah') {
            $query->where('harga_tiket', '<=', 25000);
        } elseif ($request->harga === 'sedang') {
            $query->whereBetween('harga_tiket', [26000, 50000]);
        } elseif ($request->harga === 'mahal') {
            $query->where('harga_tiket', '>', 50000);
        }

        $perPage = min(max((int) $request->input('per_page', 10), 1), 50);
        $wisatas = $query->latest()->paginate($perPage);

        $wisatas->getCollection()->transform(fn ($wisata) => $this->formatWisata($wisata));

        return response()->json([
            'success' => true,
            'message' => 'Daftar wisata berhasil diambil.',
            'data' => $wisatas,
        ]);
    }

    public function rekomendasi(Request $request, RekomendasiWisataService $service)
    {
        $data = $request->validate([
            'minat' => 'required_without:referensi_id|nullable|string|max:250',
            'referensi_id' => 'required_without:minat|nullable|integer|exists:wisatas,id',
        ]);
        $results = $service->urutkan(
            $this->queryKatalog()->get(), $data['minat'] ?? '', isset($data['referensi_id']) ? (int) $data['referensi_id'] : null
        );

        return response()->json([
            'success' => true,
            'data' => array_map(fn ($entry) => $this->formatWisata($entry['wisata']), $results),
        ]);
    }

    public function ulasan(int $id)
    {
        Wisata::findOrFail($id);
        return response()->json(app(UlasanKatalogService::class)->daftar('wisata_reviews', 'wisata_id', $id));
    }

    public function simpanUlasan(Request $request, int $id, UlasanKatalogService $service)
    {
        Wisata::findOrFail($id);
        $data = $request->validate([
            'rating' => 'required|integer|between:1,5',
            'ulasan' => 'nullable|string|max:1000',
        ]);
        $owner = $request->user()->id;

        if (!$service->punyaTransaksiLunas($owner, 'tiket', $id)) {
            return response()->json([
                'success' => false,
                'message' => 'Rating hanya dapat dikirim setelah tiket destinasi ini lunas.',
            ], 403);
        }

        $service->simpan('wisata_reviews', 'wisata_id', $id, $owner, $data);

        return response()->json(['success' => true, 'message' => 'Rating tersimpan.']);
    }

    public function show($id)
    {
        $wisata = $this->queryKatalog()->find($id);

        if (!$wisata) {
            return response()->json([
                'success' => false,
                'message' => 'Data wisata tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail wisata berhasil diambil.',
            'data' => array_merge($this->formatWisata($wisata), [
                'created_at' => $wisata->created_at,
                'updated_at' => $wisata->updated_at,
            ]),
        ]);
    }

    private function queryKatalog(): Builder
    {
        return app(UlasanKatalogService::class)->ringkasan(Wisata::query(), 'wisata_reviews', 'wisata_id');
    }

    private function formatWisata(Wisata $wisata): array
    {
        return [
            'id' => $wisata->id,
            'nama_wisata' => $wisata->nama_wisata,
            'lokasi' => $wisata->lokasi,
            'deskripsi' => $wisata->deskripsi,
            'harga_tiket' => (int) $wisata->harga_tiket,
            'jumlah_ulasan' => (int) ($wisata->jumlah_ulasan ?? 0),
            'rata_rata_rating' => round((float) ($wisata->rata_rata_rating ?? 0), 1),
            'gambar' => \App\Support\CatalogImage::url($wisata->gambar),
        ];
    }
}
