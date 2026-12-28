<?php

namespace App\Http\Controllers;

use App\Models\TourGuide;
use Illuminate\Http\Request;
use App\Models\BookingTourGuide;

class TourGuideController extends Controller
{
    // Halaman publik + pencarian (nomor 7)
    public function index(Request $request)
    {
        $query = TourGuide::with(['reviews' => function ($reviews) {
            $reviews->where('visibility', 'public')
                ->with('latestSentimentPrediction');
        }]);

        if ($request->filled('q')) {
            $query->whereLike('nama_guide', '%' . $request->q . '%');
        }
        if ($request->filled('bahasa')) {
            $query->whereLike('bahasa', '%' . $request->bahasa . '%');
        }
        if ($request->filled('harga_min')) {
            $query->where('harga', '>=', $request->harga_min);
        }
        if ($request->filled('harga_max')) {
            $query->where('harga', '<=', $request->harga_max);
        }

        $tourGuides = $query->get();
        $tourGuides->each(function (TourGuide $guide) {
            $labels = $guide->reviews
                ->map(fn ($review) => $review->latestSentimentPrediction?->label)
                ->filter();

            $guide->setAttribute('average_rating', $guide->reviews->avg('rating'));
            $guide->setAttribute('sentiment_counts', $labels->countBy());
        });

        return view('tour-guide.index', compact('tourGuides'));
    }

    // Dashboard: hanya guide milik sendiri (nomor 1)
    public function dashboard()
    {
        $guides = TourGuide::where('wisatawan_id', session('user_id'))->get();

        $bookings = BookingTourGuide::with('guideReview.latestSentimentPrediction')
            ->whereIn('tour_guide_id', $guides->pluck('id'))
            ->latest()
            ->get();

        $guideNames = $guides->pluck('nama_guide', 'id');

        return view('role.tour-guide-dashboard', compact('guides', 'bookings', 'guideNames'));
    }

    public function completeBooking($id)
    {
        $guideIds = TourGuide::where('wisatawan_id', session('user_id'))->pluck('id');
        $booking = BookingTourGuide::whereIn('tour_guide_id', $guideIds)->findOrFail($id);

        abort_unless($booking->status === 'Lunas', 409, 'Layanan hanya dapat diselesaikan setelah pembayaran lunas.');

        $booking->update(['status' => 'Selesai']);

        return redirect('/tour-guide-dashboard')->with('success', 'Layanan ditandai selesai. Wisatawan sekarang dapat memberikan ulasan.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_guide' => 'required',
            'bahasa' => 'required',
            'kontak' => 'required',
            'harga' => 'required|numeric|min:0',
            'pengalaman' => 'required',
            'deskripsi' => 'required',
            'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $file = $request->file('gambar');
        $directory = public_path('gambar_guide');
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }
        $filename = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
        $file->move($directory, $filename);

        TourGuide::create([
            'wisatawan_id' => session('user_id'),
            'nama_guide' => $request->nama_guide,
            'bahasa' => $request->bahasa,
            'kontak' => $request->kontak,
            'harga' => $request->harga,
            'pengalaman' => $request->pengalaman,
            'deskripsi' => $request->deskripsi,
            'gambar' => '/gambar_guide/' . $filename,
        ]);

        return redirect('/tour-guide-dashboard')
            ->with('success', 'Profil tour guide berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $guide = TourGuide::findOrFail($id);
        $this->cekPemilik($guide);

        return view('role.edit-tour-guide', compact('guide'));
    }

    public function update(Request $request, $id)
    {
        $guide = TourGuide::findOrFail($id);
        $this->cekPemilik($guide);

        $request->validate([
            'nama_guide' => 'required',
            'bahasa' => 'required',
            'kontak' => 'required',
            'harga' => 'required|numeric|min:0',
            'pengalaman' => 'required',
            'deskripsi' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'nama_guide', 'bahasa', 'kontak', 'harga', 'pengalaman', 'deskripsi',
        ]);

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($guide->gambar); // nomor 5: hapus foto lama

            $file = $request->file('gambar');
            $directory = public_path('gambar_guide');
            if (!is_dir($directory)) {
                mkdir($directory, 0755, true);
            }
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
            $file->move($directory, $filename);

            $data['gambar'] = '/gambar_guide/' . $filename;
        }

        $guide->update($data);

        return redirect('/tour-guide-dashboard')
            ->with('success', 'Tour guide berhasil diupdate.');
    }

    public function delete($id)
    {
        $guide = TourGuide::findOrFail($id);
        $this->cekPemilik($guide);

        $this->hapusGambar($guide->gambar); // nomor 5
        $guide->delete();

        return redirect('/tour-guide-dashboard')
            ->with('success', 'Tour guide berhasil dihapus.');
    }

    // ---------- fungsi bantu ----------

    private function cekPemilik($guide)
    {
        if ((int) $guide->wisatawan_id !== (int) session('user_id')) {
            abort(403, 'Kamu tidak berhak mengubah profil ini.');
        }
    }

    private function hapusGambar($path)
    {
        if ($path && !str_starts_with($path, 'http')) {
            $full = public_path(ltrim($path, '/'));
            if (is_file($full)) {
                @unlink($full);
            }
        }
    }


}
