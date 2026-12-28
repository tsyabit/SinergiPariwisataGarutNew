<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Wisata;
use App\Models\Penginapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\URL;

class TransaksiController extends Controller
{
    private function cekWisatawan()
    {
        $role = session('user_role');

        if (
            !session()->has('wisatawan_id') ||
            in_array($role, [
                'admin',
                'pemilik_wisata',
                'pemilik_penginapan',
                'tour_guide'
            ])
        ) {
            return redirect('/login')
                ->with('error', 'Silakan login sebagai wisatawan terlebih dahulu.');
        }

        return null;
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES CHECKOUT
    |--------------------------------------------------------------------------
    */

    public function checkout(Request $request)
    {
        if ($redirect = $this->cekWisatawan()) {
            return $redirect;
        }

        $cart = session('keranjang', []);

        if (empty($cart)) {
            return redirect('/keranjang')
                ->with('error', 'Keranjang masih kosong.');
        }

        $wisatawanId = session('wisatawan_id');

        $transaksi = DB::transaction(function () use ($cart, $wisatawanId) {

            $kodeTransaksi = 'TRX-' . now()->format('YmdHis')
                . '-' . strtoupper(Str::random(5));

            $transaksi = Transaksi::create([
                'kode_transaksi' => $kodeTransaksi,
                'wisatawan_id' => $wisatawanId,
                'total_harga' => 0,
                'status_pembayaran' => 'Belum Dibayar',
            ]);

            $total = 0;

            foreach ($cart as $item) {

                if (
                    !isset($item['type'], $item['id'], $item['quantity']) ||
                    (int) $item['quantity'] < 1
                ) {
                    throw new \Exception('Data keranjang tidak valid.');
                }

                $jumlah = (int) $item['quantity'];

                /*
                |--------------------------------------------------------------------------
                | ITEM TIKET WISATA
                |--------------------------------------------------------------------------
                */

                if ($item['type'] === 'tiket') {

                    if (empty($item['tanggal_kunjungan'])) {
                        throw new \Exception(
                            'Tanggal kunjungan tiket harus diisi.'
                        );
                    }

                    $tanggalKunjungan = Carbon::parse(
                        $item['tanggal_kunjungan']
                    )->startOfDay();

                    if ($tanggalKunjungan->lt(today())) {
                        throw new \Exception(
                            'Tanggal kunjungan tiket tidak boleh sudah lewat.'
                        );
                    }

                    $wisata = Wisata::findOrFail($item['id']);

                    $harga = (float) $wisata->harga_tiket;
                    $subtotal = $harga * $jumlah;

                    DetailTransaksi::create([
                        'transaksi_id' => $transaksi->id,
                        'jenis_item' => 'tiket',
                        'item_id' => $wisata->id,
                        'nama_item' => $wisata->nama_wisata,
                        'harga_satuan' => $harga,
                        'jumlah' => $jumlah,
                        'subtotal' => $subtotal,
                        'tanggal_kunjungan' => $tanggalKunjungan->toDateString(),
                    ]);

                    $total += $subtotal;
                }

                /*
                |--------------------------------------------------------------------------
                | ITEM PENGINAPAN
                |--------------------------------------------------------------------------
                */

                elseif ($item['type'] === 'penginapan') {

                    if (
                        empty($item['tanggal_checkin']) ||
                        empty($item['tanggal_checkout'])
                    ) {
                        throw new \Exception(
                            'Tanggal check-in dan check-out harus diisi.'
                        );
                    }

                    $checkin = Carbon::parse(
                        $item['tanggal_checkin']
                    )->startOfDay();

                    $checkout = Carbon::parse(
                        $item['tanggal_checkout']
                    )->startOfDay();

                    if ($checkin->lt(today())) {
                        throw new \Exception(
                            'Tanggal check-in tidak boleh sudah lewat.'
                        );
                    }

                    if ($checkout->lessThanOrEqualTo($checkin)) {
                        throw new \Exception(
                            'Tanggal check-out harus setelah check-in.'
                        );
                    }

                    $penginapan = Penginapan::findOrFail($item['id']);

                    $jumlahMalam = (int) $checkin->diffInDays(
                        $checkout,
                        false
                    );

                    $harga = (float) $penginapan->harga_per_malam;

                    $subtotal = $harga * $jumlah * $jumlahMalam;

                    DetailTransaksi::create([
                        'transaksi_id' => $transaksi->id,
                        'jenis_item' => 'penginapan',
                        'item_id' => $penginapan->id,
                        'nama_item' => $penginapan->nama_penginapan,
                        'harga_satuan' => $harga,
                        'jumlah' => $jumlah,
                        'subtotal' => $subtotal,
                        'tanggal_checkin' => $checkin->toDateString(),
                        'tanggal_checkout' => $checkout->toDateString(),
                        'jumlah_kamar' => $jumlah,
                    ]);

                    $total += $subtotal;
                }

                else {
                    throw new \Exception('Jenis item tidak dikenali.');
                }
            }

            if ($total <= 0) {
                throw new \Exception(
                    'Total transaksi tidak valid. Periksa kembali keranjang.'
                );
            }

            $transaksi->update([
                'total_harga' => $total,
            ]);

            return $transaksi;
        });

        // Keranjang dikosongkan hanya setelah transaksi berhasil dibuat.
        session()->forget('keranjang');

        return redirect()
            ->route('transaksi.detail', $transaksi->id)
            ->with('success', 'Checkout berhasil. Silakan lanjutkan pembayaran.');
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL TRANSAKSI
    |--------------------------------------------------------------------------
    */

    public function detail($id)
    {
        if ($redirect = $this->cekWisatawan()) {
            return $redirect;
        }

        $transaksi = Transaksi::with('detailTransaksis')
            ->where('wisatawan_id', session('wisatawan_id'))
            ->findOrFail($id);

        return view('transaksi.detail', compact('transaksi'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPLOAD BUKTI PEMBAYARAN
    |--------------------------------------------------------------------------
    */

    public function uploadBukti(Request $request, $id)
    {
        if ($redirect = $this->cekWisatawan()) {
            return $redirect;
        }

        $request->validate([
            'metode_pembayaran' => 'required|string|max:100',
            'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $transaksi = Transaksi::where(
            'wisatawan_id',
            session('wisatawan_id')
        )->findOrFail($id);

        if ($transaksi->status_pembayaran !== 'Belum Dibayar') {
            return back()->with(
                'error',
                'Transaksi ini tidak dapat menerima bukti pembayaran baru.'
            );
        }

        $path = $request->file('bukti_pembayaran')
            ->store('bukti-pembayaran', 'public');

        $transaksi->update([
            'metode_pembayaran' => $request->metode_pembayaran,
            'bukti_pembayaran' => $path,
            'status_pembayaran' => 'Menunggu Konfirmasi',
        ]);

        return redirect()
            ->route('transaksi.detail', $transaksi->id)
            ->with('success', 'Bukti pembayaran berhasil dikirim.');
    }

    /*
    |--------------------------------------------------------------------------
    | RIWAYAT TRANSAKSI WISATAWAN
    |--------------------------------------------------------------------------
    */

    public function riwayat()
    {
        if ($redirect = $this->cekWisatawan()) {
            return $redirect;
        }

        $transaksis = Transaksi::with('detailTransaksis')
            ->where('wisatawan_id', session('wisatawan_id'))
            ->latest()
            ->get();

        return view('transaksi.riwayat', compact('transaksis'));
    }

    /*
    |--------------------------------------------------------------------------
    | DAFTAR TRANSAKSI ADMIN
    |--------------------------------------------------------------------------
    */
    /*
|--------------------------------------------------------------------------
| E-TIKET TRANSAKSI GABUNGAN
|--------------------------------------------------------------------------
*/

public function eTiket($id)
{
    if ($redirect = $this->cekWisatawan()) {
        return $redirect;
    }

    $transaksi = Transaksi::with([
        'wisatawan',
        'detailTransaksis'
    ])
        ->where('wisatawan_id', session('wisatawan_id'))
        ->where('status_pembayaran', 'Lunas')
        ->whereHas('detailTransaksis', function ($query) {
            $query->where('jenis_item', 'tiket');
        })
        ->findOrFail($id);

    $detailTikets = $transaksi->detailTransaksis
        ->where('jenis_item', 'tiket');

    foreach ($detailTikets as $tiket) {
        $tiket->qr_url = URL::temporarySignedRoute(
            'transaksi.verifikasi-tiket',
            now()->addYears(2),
            ['detail' => $tiket->id]
        );
    }

    return view('transaksi.etiket', compact(
        'transaksi',
        'detailTikets'
    ));
}
    public function adminIndex(Request $request)
    {
        abort_unless(session('user_role') === 'admin', 403);

        $query = Transaksi::with(['detailTransaksis', 'wisatawan'])->latest();

        if ($request->filled('status') && in_array($request->status, ['Belum Dibayar', 'Menunggu Konfirmasi', 'Lunas'], true)) {
            $query->where('status_pembayaran', $request->status);
        }

        $transaksis = $query->get();

        $summary = [
            'total' => Transaksi::count(),
            'pending' => Transaksi::where('status_pembayaran', 'Menunggu Konfirmasi')->count(),
            'lunas' => Transaksi::where('status_pembayaran', 'Lunas')->count(),
            'belum_dibayar' => Transaksi::where('status_pembayaran', 'Belum Dibayar')->count(),
        ];

        return view('admin.transaksi.index', compact('transaksis', 'summary'));
    }

public function verifikasiTiket($detail)
{
    $tiket = DetailTransaksi::with([
        'transaksi',
        'transaksi.wisatawan'
    ])
        ->where('jenis_item', 'tiket')
        ->findOrFail($detail);

    abort_unless(
        $tiket->transaksi &&
        $tiket->transaksi->status_pembayaran === 'Lunas',
        404
    );

    return view('transaksi.verifikasi_tiket', compact('tiket'));
}
    /*
    |--------------------------------------------------------------------------
    | KONFIRMASI PEMBAYARAN ADMIN
    |--------------------------------------------------------------------------
    */

    public function konfirmasi($id)
    {
        abort_unless(session('user_role') === 'admin', 403);

        $transaksi = Transaksi::findOrFail($id);

        if (
            $transaksi->status_pembayaran !== 'Menunggu Konfirmasi' ||
            empty($transaksi->bukti_pembayaran)
        ) {
            return back()->with(
                'error',
                'Transaksi belum memiliki bukti pembayaran yang valid.'
            );
        }

        $transaksi->update([
            'status_pembayaran' => 'Lunas',
        ]);

        return back()->with(
            'success',
            'Pembayaran transaksi berhasil dikonfirmasi.'
        );
    }
}
