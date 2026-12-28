<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\KeranjangItem;
use App\Models\Penginapan;
use App\Models\Wisata;
use App\Models\TourGuide;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CartController extends Controller
{
    private function getProduk(string $jenis, int $id)
    {
        if ($jenis === 'tiket') {
            return Wisata::find($id);
        }

        if ($jenis === 'penginapan') {
            return Penginapan::find($id);
        }

        return $jenis === 'tour_guide' ? TourGuide::find($id) : null;
    }

    private function formatItem(KeranjangItem $item): ?array
    {
        $produk = $this->getProduk($item->jenis_item, (int) $item->item_id);

        if (!$produk) {
            return null;
        }

        $harga = (int) match ($item->jenis_item) {
            'tiket' => $produk->harga_tiket,
            'penginapan' => $produk->harga_per_malam,
            'tour_guide' => $produk->harga,
        };

        $subtotal = $harga * (int) $item->quantity;
        $malam = null;

        if ($item->jenis_item === 'penginapan') {
            $malam = ($item->tanggal_checkin && $item->tanggal_checkout)
                ? (int) Carbon::parse($item->tanggal_checkin)
                    ->diffInDays(Carbon::parse($item->tanggal_checkout))
                : 0;

            $subtotal *= $malam;
        }

        $gambar = \App\Support\CatalogImage::url($produk->gambar);

        return [
            'id' => $item->id,
            'jenis_item' => $item->jenis_item,
            'item_id' => (int) $item->item_id,
            'nama_item' => match ($item->jenis_item) {
                'tiket' => $produk->nama_wisata,
                'penginapan' => $produk->nama_penginapan,
                'tour_guide' => $produk->nama_guide,
            },
            'lokasi' => $produk->lokasi ?? '',
            'gambar' => $gambar,
            'harga_satuan' => $harga,
            'quantity' => (int) $item->quantity,
            'tanggal_kunjungan' => $item->tanggal_kunjungan?->format('Y-m-d'),
            'tanggal_checkin' => $item->tanggal_checkin?->format('Y-m-d'),
            'tanggal_checkout' => $item->tanggal_checkout?->format('Y-m-d'),
            'jumlah_malam' => $malam,
            'subtotal' => (int) $subtotal,
        ];
    }

    public function index(Request $request)
    {
        $items = KeranjangItem::where('wisatawan_id', $request->user()->id)
            ->latest()
            ->get();

        $data = $items
            ->map(fn ($item) => $this->formatItem($item))
            ->filter()
            ->values();

        return response()->json([
            'success' => true,
            'data' => $data,
            'total_harga' => (int) $data->sum('subtotal'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_item' => ['required', Rule::in(['tiket', 'penginapan', 'tour_guide'])],
            'item_id' => 'required|integer|min:1',
            'catatan' => 'exclude_unless:jenis_item,tour_guide|nullable|string|max:1000',
            'quantity' => 'nullable|integer|min:1|max:100',
            'tanggal_kunjungan' => 'required_if:jenis_item,tour_guide|nullable|date|after_or_equal:today',
            'tanggal_checkin' => 'nullable|date|after_or_equal:today',
            'tanggal_checkout' => 'nullable|date|after:tanggal_checkin',
        ]);

        $produk = $this->getProduk($validated['jenis_item'], (int) $validated['item_id']);

        if (!$produk) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan.',
            ], 404);
        }

        if ($validated['jenis_item'] === 'tour_guide' && ($validated['quantity'] ?? 1) > 50) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'quantity' => 'Jumlah peserta maksimal 50 orang.',
            ]);
        }

        $wisatawanId = $request->user()->id;
        $qty = (int) ($validated['quantity'] ?? 1);

        $item = KeranjangItem::firstOrCreate(
            [
                'wisatawan_id' => $wisatawanId,
                'jenis_item' => $validated['jenis_item'],
                'item_id' => $validated['item_id'],
            ],
            [
                'quantity' => $qty,
                'catatan' => $validated['catatan'] ?? null,
                'tanggal_kunjungan' => $validated['tanggal_kunjungan'] ?? null,
                'tanggal_checkin' => $validated['tanggal_checkin'] ?? null,
                'tanggal_checkout' => $validated['tanggal_checkout'] ?? null,
            ]
        );

        if (!$item->wasRecentlyCreated) {
            if ($item->jenis_item === 'tour_guide') {
                $item->update([
                    'quantity' => $qty,
                    'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
                    'catatan' => $validated['catatan'] ?? null,
                ]);
            } else {
                $item->increment('quantity', $qty);
            }

            $updates = array_filter([
                'tanggal_kunjungan' => $validated['tanggal_kunjungan'] ?? null,
                'tanggal_checkin' => $validated['tanggal_checkin'] ?? null,
                'tanggal_checkout' => $validated['tanggal_checkout'] ?? null,
            ], fn ($v) => $v !== null);

            if (!empty($updates)) {
                $item->update($updates);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan ke keranjang.',
            'data' => $this->formatItem($item->fresh()),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $item = KeranjangItem::where('wisatawan_id', $request->user()->id)
            ->findOrFail($id);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', $item->jenis_item === 'tour_guide' ? 'max:50' : 'max:100'],
            'tanggal_kunjungan' => 'nullable|date|after_or_equal:today',
            'tanggal_checkin' => 'nullable|date|after_or_equal:today',
            'tanggal_checkout' => 'nullable|date|after:tanggal_checkin',
        ]);

        if ($item->jenis_item !== 'penginapan') {
            if (empty($validated['tanggal_kunjungan'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tanggal kunjungan wajib diisi.',
                ], 422);
            }

            $item->update([
                'quantity' => $validated['quantity'],
                'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
            ]);
        } else {
            if (empty($validated['tanggal_checkin']) || empty($validated['tanggal_checkout'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tanggal check-in dan check-out wajib diisi.',
                ], 422);
            }

            $item->update([
                'quantity' => $validated['quantity'],
                'tanggal_checkin' => $validated['tanggal_checkin'],
                'tanggal_checkout' => $validated['tanggal_checkout'],
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Keranjang berhasil diperbarui.',
            'data' => $this->formatItem($item->fresh()),
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $item = KeranjangItem::where('wisatawan_id', $request->user()->id)
            ->findOrFail($id);

        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item berhasil dihapus dari keranjang.',
        ]);
    }
}
