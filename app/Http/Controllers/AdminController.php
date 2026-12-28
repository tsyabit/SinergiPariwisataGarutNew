<?php

namespace App\Http\Controllers;

use App\Models\BookingPenginapan;
use App\Models\BookingTourGuide;
use App\Models\Pemesanan;
use App\Models\Penginapan;
use App\Models\Tiket;
use App\Models\TourGuide;
use App\Models\Transaksi;
use App\Models\Wisata;
use App\Models\Wisatawan;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Data master
        $totalWisata = Wisata::count();
        $totalTiket = Tiket::count();
        $totalPenginapan = Penginapan::count();
        $totalGuide = TourGuide::count();
        $totalWisatawan = Wisatawan::where('role', 'wisatawan')->count();

        // Transaksi gabungan tiket + penginapan
        $totalTransaksi = Transaksi::count();
        $transaksiLunas = Transaksi::where('status_pembayaran', 'Lunas')->count();
        $transaksiPending = Transaksi::where('status_pembayaran', 'Menunggu Konfirmasi')->count();
        $transaksiBelumDibayar = Transaksi::where('status_pembayaran', 'Belum Dibayar')->count();
        $totalPendapatanTransaksi = (float) Transaksi::where('status_pembayaran', 'Lunas')->sum('total_harga');

        // Booking Tour Guide
        $totalBookingGuide = BookingTourGuide::count();
        $bookingGuideLunas = BookingTourGuide::where('status_pembayaran', 'Lunas')->count();
        $bookingGuidePending = BookingTourGuide::where('status_pembayaran', '!=', 'Lunas')->count();
        $pendapatanGuide = (float) BookingTourGuide::where('status_pembayaran', 'Lunas')->sum('total_harga');

        $totalPendapatan = $totalPendapatanTransaksi + $pendapatanGuide;

        $transaksis = Transaksi::with(['detailTransaksis', 'wisatawan'])
            ->latest()
            ->take(10)
            ->get();

        $bookingTourGuides = BookingTourGuide::with(['tourGuide', 'wisatawan', 'guideReview.latestSentimentPrediction'])
            ->latest()
            ->get();

        $totalPesananLama = Pemesanan::count() + BookingPenginapan::count();

        return view('admin.dashboard', compact(
            'totalWisata',
            'totalTiket',
            'totalPenginapan',
            'totalGuide',
            'totalWisatawan',
            'totalTransaksi',
            'transaksiLunas',
            'transaksiPending',
            'transaksiBelumDibayar',
            'totalPendapatan',
            'totalPendapatanTransaksi',
            'totalBookingGuide',
            'bookingGuideLunas',
            'bookingGuidePending',
            'transaksis',
            'bookingTourGuides',
            'totalPesananLama'
        ));
    }

    public function konfirmasiTourGuide($id)
    {
        $booking = BookingTourGuide::findOrFail($id);

        if ($booking->status_pembayaran === 'Lunas') {
            return redirect()->route('admin.dashboard')
                ->with('info', 'Pembayaran tour guide ini sudah lunas.');
        }

        if (empty($booking->bukti_pembayaran)) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Bukti pembayaran tour guide belum diunggah.');
        }

        $booking->update([
            'status_pembayaran' => 'Lunas',
            'status' => 'Lunas',
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Pembayaran tour guide berhasil dikonfirmasi.');
    }

    public function konfirmasi($id)
    {
        $pemesanan = Pemesanan::findOrFail($id);
        $pemesanan->update(['status_pembayaran' => 'Lunas']);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Pembayaran pesanan lama berhasil dikonfirmasi.');
    }

    public function konfirmasiPenginapan($id)
    {
        $booking = BookingPenginapan::findOrFail($id);
        $booking->update([
            'status_pembayaran' => 'Lunas',
            'status' => 'Lunas',
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Pembayaran penginapan lama berhasil dikonfirmasi.');
    }
}
