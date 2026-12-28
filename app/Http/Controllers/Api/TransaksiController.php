<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\KeranjangItem;
use App\Models\Wisata;
use App\Models\Penginapan;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use Illuminate\Support\Facades\URL;

class TransaksiController extends Controller
{
    public function checkout(Request $request)
    {
        $wisatawanId = $request->user()->id;

        [$transaksi, $bookingGuideIds] = DB::transaction(function () use ($request, $wisatawanId) {
            $keranjang = KeranjangItem::where('wisatawan_id', $wisatawanId)
                ->orderBy('item_id')->lockForUpdate()->get();

            if ($keranjang->isEmpty()) {
                throw ValidationException::withMessages(['keranjang' => 'Keranjang masih kosong.']);
            }

            $bookingGuideIds = [];
            foreach ($keranjang->where('jenis_item', 'tour_guide') as $item) {
                $guide = \App\Models\TourGuide::find($item->item_id);
                if (!$guide || !$item->tanggal_kunjungan || $item->tanggal_kunjungan->lt(Carbon::today())
                    || $item->quantity < 1 || $item->quantity > 50) {
                    throw ValidationException::withMessages([
                        'keranjang' => 'Periksa kembali tour guide, tanggal booking, dan jumlah peserta.',
                    ]);
                }
                $bookingGuideIds[] = BookingTourGuideController::buatBooking($request->user(), $guide, [
                    'tanggal_booking' => $item->tanggal_kunjungan->toDateString(),
                    'jumlah_orang' => $item->quantity,
                    'catatan' => $item->catatan,
                ])->id;
            }

            $itemTransaksi = $keranjang->where('jenis_item', '!=', 'tour_guide');
            if ($itemTransaksi->isEmpty()) {
                KeranjangItem::whereKey($keranjang->modelKeys())->delete();

                return [null, $bookingGuideIds];
            }

            $totalHarga = 0;

            $kodeTransaksi = 'TRX-' .
                now()->format('YmdHis') . '-' .
                Str::upper(Str::random(5));

            $transaksi = Transaksi::create([
                'kode_transaksi' => $kodeTransaksi,
                'wisatawan_id' => $wisatawanId,
                'total_harga' => 0,
                'status_pembayaran' => 'Belum Dibayar',
            ]);

            foreach ($itemTransaksi as $item) {

                // Checkout tiket wisata
                if ($item->jenis_item === 'tiket') {

                    $wisata = Wisata::find($item->item_id);

                    if (!$wisata) {
                        throw ValidationException::withMessages([
                            'keranjang' => [
                                'Data wisata tidak ditemukan.',
                            ],
                        ]);
                    }

                    if (
                        !$item->tanggal_kunjungan ||
                        Carbon::parse($item->tanggal_kunjungan)->lt(
                            Carbon::today()
                        )
                    ) {
                        throw ValidationException::withMessages([
                            'tanggal_kunjungan' => [
                                'Tanggal kunjungan wajib diisi dan tidak boleh di masa lalu.',
                            ],
                        ]);
                    }

                    $harga = $wisata->harga_tiket;
                    $subtotal = $harga * $item->quantity;

                    DetailTransaksi::create([
                        'transaksi_id' => $transaksi->id,
                        'jenis_item' => 'tiket',
                        'item_id' => $wisata->id,
                        'nama_item' => $wisata->nama_wisata,
                        'harga_satuan' => $harga,
                        'jumlah' => $item->quantity,
                        'subtotal' => $subtotal,
                        'tanggal_kunjungan' => $item->tanggal_kunjungan,
                    ]);

                    $totalHarga += $subtotal;
                }

                // Checkout penginapan
                elseif ($item->jenis_item === 'penginapan') {

                    $penginapan = Penginapan::lockForUpdate()->find($item->item_id);

                    if (!$penginapan) {
                        throw ValidationException::withMessages([
                            'keranjang' => [
                                'Data penginapan tidak ditemukan.',
                            ],
                        ]);
                    }

                    if (
                        !$item->tanggal_checkin ||
                        !$item->tanggal_checkout
                    ) {
                        throw ValidationException::withMessages([
                            'tanggal_menginap' => [
                                'Tanggal check-in dan check-out wajib diisi.',
                            ],
                        ]);
                    }

                    $checkin = Carbon::parse($item->tanggal_checkin);
                    $checkout = Carbon::parse($item->tanggal_checkout);

                    if (
                        $checkin->lt(Carbon::today()) ||
                        !$checkout->gt($checkin)
                    ) {
                        throw ValidationException::withMessages([
                            'tanggal_menginap' => [
                                'Tanggal menginap tidak valid.',
                            ],
                        ]);
                    }

                    $stok = app(\App\Services\KetersediaanKamarService::class)->periksa(
                        $penginapan, $checkin->toDateString(), $checkout->toDateString(), $item->quantity, kunci: true
                    );
                    if (!$stok['tersedia']) {
                        throw ValidationException::withMessages(['keranjang' => $stok['pesan']]);
                    }

                    $jumlahMalam = (int) $checkin->diffInDays($checkout);

                    $harga = $penginapan->harga_per_malam;

                    $subtotal = $harga *
                        $item->quantity *
                        $jumlahMalam;

                    DetailTransaksi::create([
                        'transaksi_id' => $transaksi->id,
                        'jenis_item' => 'penginapan',
                        'item_id' => $penginapan->id,
                        'nama_item' => $penginapan->nama_penginapan,
                        'harga_satuan' => $harga,
                        'jumlah' => $item->quantity,
                        'subtotal' => $subtotal,
                        'tanggal_checkin' => $item->tanggal_checkin,
                        'tanggal_checkout' => $item->tanggal_checkout,
                        'jumlah_kamar' => $item->quantity,
                    ]);

                    $totalHarga += $subtotal;
                }
                else {
                    throw ValidationException::withMessages([
                        'keranjang' => [
                            'Jenis item tidak valid dalam keranjang.',
                        ],
                    ]);
                }
            }

            if ($totalHarga <= 0) {
                throw ValidationException::withMessages([
                    'keranjang' => [
                        'Total transaksi harus lebih dari nol.',
                    ],
                ]);
            }

            $transaksi->update([
                'total_harga' => $totalHarga,
            ]);

            // Hapus keranjang setelah transaksi berhasil dibuat
            KeranjangItem::whereKey($keranjang->modelKeys())->delete();

            return [$transaksi->load('detailTransaksis'), $bookingGuideIds];
        });

        return response()->json([
            'success' => true,
            'message' => 'Checkout berhasil. Silakan lanjutkan pembayaran.',
            'data' => $transaksi,
            'booking_guide_ids' => $bookingGuideIds,
        ], 201);
    }

    // Menampilkan riwayat transaksi wisatawan
    public function index(Request $request)
    {
        $transaksis = Transaksi::with('detailTransaksis')
            ->where('wisatawan_id', $request->user()->id)
            ->latest()
            ->get()
            ->map(fn ($trx) => $this->formatTransaksi($trx));

        return response()->json([
            'success' => true,
            'data' => $transaksis,
        ]);
    }

    // Menampilkan detail transaksi
    public function show(Request $request, $id)
    {
        $transaksi = Transaksi::with('detailTransaksis')
            ->where('wisatawan_id', $request->user()->id)
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $this->formatTransaksi($transaksi),
        ]);
    }

    private function formatTransaksi(Transaksi $trx): array
    {
        return [
            'id' => $trx->id,
            'kode_transaksi' => $trx->kode_transaksi,
            'wisatawan_id' => $trx->wisatawan_id,
            'total_harga' => (float) $trx->total_harga,
            'status_pembayaran' => $trx->status_pembayaran,
            'metode_pembayaran' => $trx->metode_pembayaran,
            'bukti_pembayaran' => $trx->bukti_pembayaran,
            'bukti_pembayaran_url' => $trx->bukti_pembayaran
                ? url('storage/' . ltrim($trx->bukti_pembayaran, '/'))
                : null,
            'created_at' => $trx->created_at?->toISOString(),
            'detail_transaksis' => $trx->detailTransaksis->map(function ($d) {
                return [
                    'id' => $d->id,
                    'jenis_item' => $d->jenis_item,
                    'item_id' => $d->item_id,
                    'nama_item' => $d->nama_item,
                    'harga_satuan' => (float) $d->harga_satuan,
                    'jumlah' => (int) $d->jumlah,
                    'subtotal' => (float) $d->subtotal,
                    'tanggal_kunjungan' => $d->tanggal_kunjungan?->format('Y-m-d'),
                    'tanggal_checkin' => $d->tanggal_checkin?->format('Y-m-d'),
                    'tanggal_checkout' => $d->tanggal_checkout?->format('Y-m-d'),
                    'jumlah_kamar' => $d->jumlah_kamar ? (int) $d->jumlah_kamar : null,
                ];
            })->values(),
        ];
    }

// Upload bukti pembayaran
public function uploadBukti(Request $request, $id)
{
    $validated = $request->validate([
        'metode_pembayaran' => 'required|string|max:100',
        'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
    ]);

    $transaksi = Transaksi::where(
        'wisatawan_id',
        $request->user()->id
    )->findOrFail($id);

    if ($transaksi->status_pembayaran !== 'Belum Dibayar') {
        return response()->json([
            'success' => false,
            'message' => 'Transaksi tidak dapat menerima bukti pembayaran baru.',
        ], 422);
    }

    $path = $request->file('bukti_pembayaran')
        ->store('bukti-pembayaran', 'public');

    $transaksi->update([
        'metode_pembayaran' => $validated['metode_pembayaran'],
        'bukti_pembayaran' => $path,
        'status_pembayaran' => 'Menunggu Konfirmasi',
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Bukti pembayaran berhasil dikirim.',
        'data' => [
            'id' => $transaksi->id,
            'kode_transaksi' => $transaksi->kode_transaksi,
            'metode_pembayaran' => $transaksi->metode_pembayaran,
            'bukti_pembayaran' => url('storage/' . ltrim($path, '/')),
            'bukti_pembayaran_url' => url('storage/' . ltrim($path, '/')),
            'status_pembayaran' => $transaksi->status_pembayaran,
        ],
    ]);
}

// Menampilkan e-tiket wisatawan
public function eTiket(Request $request, $id)
{
    $transaksi = Transaksi::with('detailTransaksis')
        ->where('wisatawan_id', $request->user()->id)
        ->where('status_pembayaran', 'Lunas')
        ->whereHas('detailTransaksis', function ($query) {
            $query->where('jenis_item', 'tiket');
        })
        ->findOrFail($id);

    $detailTikets = $transaksi->detailTransaksis
        ->where('jenis_item', 'tiket')
        ->values()
        ->map(function ($tiket) {
            return [
                'id' => $tiket->id,
                'nama_wisata' => $tiket->nama_item,
                'jumlah_tiket' => $tiket->jumlah,
                'tanggal_kunjungan' => $tiket->tanggal_kunjungan?->format('Y-m-d'),
                'qr_url' => URL::temporarySignedRoute(
                    'transaksi.verifikasi-tiket',
                    now()->addYears(2),
                    ['detail' => $tiket->id]
                ),
            ];
        });

    return response()->json([
        'success' => true,
        'message' => 'E-tiket berhasil ditemukan.',
        'data' => [
            'kode_transaksi' => $transaksi->kode_transaksi,
            'status_pembayaran' => $transaksi->status_pembayaran,
            'total_harga' => $transaksi->total_harga,
            'tiket' => $detailTikets,
        ],
    ]);
}
}
