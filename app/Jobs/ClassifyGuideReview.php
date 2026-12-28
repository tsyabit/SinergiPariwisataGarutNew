<?php

namespace App\Jobs;

use App\Models\GuideReview;
use App\Models\ModelVersion;
use App\Models\SentimentPrediction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class ClassifyGuideReview implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public array $backoff = [10, 30, 60];

    public function __construct(public int $reviewId)
    {
    }

    public function handle(): void
    {
        $review = GuideReview::find($this->reviewId);
        if (!$review) {
            return;
        }

        $review->update(['processing_status' => 'processing']);

        $url = rtrim((string) config('services.sentiment.url'), '/');
        if ($url === '') {
            throw new RuntimeException('SENTIMENT_SERVICE_URL belum diatur.');
        }

        try {
            $response = Http::timeout(30)
                ->withToken((string) config('services.sentiment.token'))
                ->post($url . '/predict', ['text' => $review->text]);
        } catch (ConnectionException $exception) {
            throw new RuntimeException('Layanan analisis sentimen tidak dapat dihubungi.', previous: $exception);
        }

        $response->throw();
        $result = $response->json();
        $allowedLabels = ['positif', 'netral', 'negatif'];

        if (!is_array($result) || !in_array($result['label'] ?? null, $allowedLabels, true) || empty($result['version'])) {
            throw new RuntimeException('Respons model sentimen tidak lengkap atau label tidak dikenal.');
        }

        $version = ModelVersion::updateOrCreate(
            ['version' => $result['version']],
            [
                'artifact_path' => (string) config('services.sentiment.artifact_path'),
                'corpus_hash' => $result['corpus_hash'] ?? null,
                'metrics_json' => $result['metrics'] ?? null,
                'activated_at' => now(),
            ]
        );

        SentimentPrediction::updateOrCreate(
            ['guide_review_id' => $review->id, 'model_version_id' => $version->id],
            ['label' => $result['label'], 'processed_at' => now()]
        );

        $review->update(['processing_status' => 'processed']);
    }

    public function failed(Throwable $exception): void
    {
        GuideReview::whereKey($this->reviewId)->update(['processing_status' => 'failed']);
        Log::warning('Prediksi sentimen ulasan gagal setelah percobaan ulang.', [
            'review_id' => $this->reviewId,
            'message' => $exception->getMessage(),
        ]);
    }
}
