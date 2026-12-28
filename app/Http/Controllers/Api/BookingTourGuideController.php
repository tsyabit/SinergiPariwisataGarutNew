<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\ClassifyGuideReview;
use App\Models\BookingTourGuide;
use App\Models\GuideReview;
use App\Models\TourGuide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BookingTourGuideController extends Controller
{
    public function index(Request $request)
    {
        $bookings = BookingTourGuide::with([
            'tourGuide',
            'guideReview.latestSentimentPrediction',
        ])
            ->where('wisatawan_id', $request->user()->id)
            ->latest()
            ->get()
            ->map(fn ($booking) => $this->formatBooking($booking));

        return response()->json([
            'success' => true,
            'data' => $bookings,
        ]);
    }

    public function show(Request $request, $id)
    {
        $booking = BookingTourGuide::with([
            'tourGuide',
            'guideReview.latestSentimentPrediction',
        ])
            ->where('wisatawan_id', $request->user()->id)
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $this->formatBooking($booking),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tour_guide_id' => 'required|integer|exists:tour_guides,id',
            'tanggal_booking' => 'required|date|after_or_equal:today',
            'jumlah_orang' => 'required|integer|min:1|max:50',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $wisatawan = $request->user();
        $guide = TourGuide::findOrFail($validated['tour_guide_id']);
        $booking = self::buatBooking($wisatawan, $guide, $validated);
        $booking->load(['tourGuide', 'guideReview.latestSentimentPrediction']);

        return response()->json([
            'success' => true,
            'message' => 'Booking tour guide berhasil dibuat.',
            'data' => $this->formatBooking($booking),
        ], 201);
    }

    public static function buatBooking($wisatawan, TourGuide $guide, array $data): BookingTourGuide
    {
        return BookingTourGuide::create([
            'wisatawan_id' => $wisatawan->id,
            'tour_guide_id' => $guide->id,
            'nama_pemesan' => $wisatawan->nama,
            'email' => $wisatawan->email,
            'tanggal_booking' => $data['tanggal_booking'],
            'jumlah_orang' => $data['jumlah_orang'],
            'total_harga' => $guide->harga * $data['jumlah_orang'],
            'catatan' => $data['catatan'] ?? null,
            'status' => 'Menunggu Pembayaran',
            'status_pembayaran' => 'Belum Dibayar',
        ]);
    }

    public function uploadBukti(Request $request, $id)
    {
        $validated = $request->validate([
            'metode_pembayaran' => 'required|string|max:100',
            'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $booking = BookingTourGuide::with(['tourGuide', 'guideReview.latestSentimentPrediction'])
            ->where('wisatawan_id', $request->user()->id)
            ->findOrFail($id);

        if ($booking->status_pembayaran !== 'Belum Dibayar') {
            return response()->json([
                'success' => false,
                'message' => 'Booking ini tidak dapat menerima bukti pembayaran baru.',
            ], 422);
        }

        $directory = public_path('bukti_tour_guide');
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $file = $request->file('bukti_pembayaran');
        $filename = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
        $file->move($directory, $filename);

        $booking->update([
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'bukti_pembayaran' => $filename,
            'status_pembayaran' => 'Menunggu Konfirmasi',
            'status' => 'Menunggu Konfirmasi',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Bukti pembayaran tour guide berhasil dikirim.',
            'data' => $this->formatBooking($booking->fresh(['tourGuide', 'guideReview.latestSentimentPrediction'])),
        ]);
    }

    public function storeReview(Request $request, $id)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|between:1,5',
            'text' => 'nullable|string|min:3|max:2000',
        ]);

        $booking = BookingTourGuide::with('guideReview')
            ->where('wisatawan_id', $request->user()->id)
            ->findOrFail($id);

        if ($booking->status !== 'Selesai' || $booking->status_pembayaran !== 'Lunas') {
            return response()->json([
                'success' => false,
                'message' => 'Ulasan hanya dapat diberikan setelah layanan selesai dan lunas.',
            ], 403);
        }

        if ($booking->guideReview) {
            return response()->json([
                'success' => false,
                'message' => 'Reservasi ini sudah memiliki ulasan.',
            ], 422);
        }

        $text = trim($validated['text'] ?? '');
        $review = GuideReview::create([
            'booking_tour_guide_id' => $booking->id,
            'rating' => (int) $validated['rating'],
            'text' => $text,
            'visibility' => 'public',
            'processing_status' => $text === '' ? 'skipped' : 'pending',
        ]);

        try {
            if ($text !== '') {
                ClassifyGuideReview::dispatch($review->id);
            }
        } catch (\Throwable $exception) {
            $review->update(['processing_status' => 'pending']);
            Log::warning('Prediksi sentimen ulasan mobile belum dapat dijadwalkan.', [
                'review_id' => $review->id,
                'message' => $exception->getMessage(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Ulasan berhasil dikirim.',
            'data' => $this->formatBooking($booking->fresh(['tourGuide', 'guideReview.latestSentimentPrediction'])),
        ], 201);
    }

    private function formatBooking(BookingTourGuide $booking): array
    {
        $guide = $booking->tourGuide;
        $review = $booking->guideReview;

        return [
            'id' => $booking->id,
            'tour_guide' => $guide ? [
                'id' => $guide->id,
                'nama_guide' => $guide->nama_guide,
                'bahasa' => $guide->bahasa,
                'kontak' => $guide->kontak,
                'harga_per_orang' => (int) $guide->harga,
                'gambar' => $guide->gambar
                    ? (str_starts_with($guide->gambar, 'http') ? $guide->gambar : url($guide->gambar))
                    : null,
            ] : null,
            'nama_pemesan' => $booking->nama_pemesan,
            'email' => $booking->email,
            'tanggal_booking' => $booking->tanggal_booking?->format('Y-m-d'),
            'jumlah_orang' => (int) $booking->jumlah_orang,
            'total_harga' => (int) $booking->total_harga,
            'catatan' => $booking->catatan,
            'status' => $booking->status,
            'status_pembayaran' => $booking->status_pembayaran,
            'metode_pembayaran' => $booking->metode_pembayaran,
            'bukti_pembayaran_url' => $booking->bukti_pembayaran
                ? url('bukti_tour_guide/' . $booking->bukti_pembayaran)
                : null,
            'review' => $review ? [
                'id' => $review->id,
                'rating' => (int) $review->rating,
                'text' => $review->text,
                'processing_status' => $review->processing_status,
                'sentiment' => $review->latestSentimentPrediction?->label,
            ] : null,
            'created_at' => $booking->created_at?->toISOString(),
        ];
    }
}
