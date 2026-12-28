<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TourGuide;
use Illuminate\Http\Request;

class TourGuideController extends Controller
{
    /**
     * Menampilkan daftar tour guide.
     */
    public function index(Request $request)
    {
        $query = TourGuide::query()
            ->with([
                'reviews' => function ($query) {
                    $query->where('visibility', 'public')
                        ->with('latestSentimentPrediction');
                }
            ]);

        // Pencarian nama guide atau deskripsi
        $search = $request->input('search', $request->input('q'));
        if (!empty($search)) {
            $query->where(function ($sub) use ($search) {
                $sub->whereLike('nama_guide', '%' . $search . '%')
                    ->orWhereLike('bahasa', '%' . $search . '%')
                    ->orWhereLike('deskripsi', '%' . $search . '%');
            });
        }

        // Filter bahasa
        if ($request->filled('bahasa')) {
            $query->whereLike('bahasa', '%' . $request->bahasa . '%'
            );
        }

        // Filter harga minimum
        if ($request->filled('harga_min')) {
            $query->where('harga', '>=', $request->harga_min);
        }

        // Filter harga maksimum
        if ($request->filled('harga_max')) {
            $query->where('harga', '<=', $request->harga_max);
        }

        $guides = $query->latest()->paginate(10);

        $guides->getCollection()->transform(function ($guide) {
            $reviews = $guide->reviews;

            $sentimentCounts = $reviews
                ->map(fn ($review) => $review->latestSentimentPrediction?->label)
                ->filter()
                ->countBy();

            return [
                'id' => $guide->id,
                'nama_guide' => $guide->nama_guide,
                'bahasa' => $guide->bahasa,
                'harga' => $guide->harga,
                'pengalaman' => $guide->pengalaman,
                'gambar' => $guide->gambar
                    ? (str_starts_with($guide->gambar, 'http')
                        ? $guide->gambar
                        : url($guide->gambar))
                    : null,
                'deskripsi' => $guide->deskripsi,
                'average_rating' => round(
                    $reviews->avg('rating') ?? 0,
                    2
                ),
                'total_reviews' => $reviews->count(),
                'sentiment_counts' => $sentimentCounts,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Daftar tour guide berhasil diambil.',
            'data' => $guides,
        ]);
    }

    /**
     * Menampilkan detail tour guide.
     */
    public function show($id)
    {
        $guide = TourGuide::with([
            'reviews' => function ($query) {
                $query->where('visibility', 'public')
                    ->with('latestSentimentPrediction');
            }
        ])->find($id);

        if (!$guide) {
            return response()->json([
                'success' => false,
                'message' => 'Tour guide tidak ditemukan.',
            ], 404);
        }

        $reviews = $guide->reviews;

        $sentimentCounts = $reviews
            ->map(fn ($review) => $review->latestSentimentPrediction?->label)
            ->filter()
            ->countBy();

        return response()->json([
            'success' => true,
            'message' => 'Detail tour guide berhasil diambil.',
            'data' => [
                'id' => $guide->id,
                'nama_guide' => $guide->nama_guide,
                'bahasa' => $guide->bahasa,
                'kontak' => $guide->kontak,
                'harga' => $guide->harga,
                'pengalaman' => $guide->pengalaman,
                'gambar' => $guide->gambar
                    ? (str_starts_with($guide->gambar, 'http')
                        ? $guide->gambar
                        : url($guide->gambar))
                    : null,
                'deskripsi' => $guide->deskripsi,
                'average_rating' => round(
                    $reviews->avg('rating') ?? 0,
                    2
                ),
                'total_reviews' => $reviews->count(),
                'sentiment_counts' => $sentimentCounts,
                'reviews' => $reviews->map(function ($review) {
                    return [
                        'id' => $review->id,
                        'rating' => $review->rating,
                        'text' => $review->text,
                        'created_at' => $review->created_at,
                        'sentiment' => $review->latestSentimentPrediction?->label,
                    ];
                })->values(),
            ],
        ]);
    }
}
