<?php

namespace App\Services;

use Illuminate\Support\Collection;

class RekomendasiWisataService
{
    public function urutkan(Collection $wisatas, string $minat, ?int $referensiId): array
    {
        $documents = [];
        $frequency = [];

        foreach ($wisatas as $wisata) {
            $words = $this->tokens(implode(' ', array_filter([
                $wisata->nama_wisata, $wisata->lokasi, $wisata->deskripsi,
            ])));
            $documents[$wisata->id] = $words;

            foreach (array_keys($words) as $word) {
                $frequency[$word] = ($frequency[$word] ?? 0) + 1;
            }
        }

        $query = $this->tokens($minat);
        foreach ($documents[$referensiId] ?? [] as $word => $count) {
            $query[$word] = ($query[$word] ?? 0) + $count;
        }

        $weights = static function (array $words) use ($frequency, $documents): array {
            $vector = [];

            foreach ($words as $word => $count) {
                if (isset($frequency[$word])) {
                    $vector[$word] = (1 + log($count)) * (1 + log((1 + count($documents)) / (1 + $frequency[$word])));
                }
            }

            return $vector;
        };

        $target = $weights($query);
        $norm = static fn (array $vector): float => sqrt(array_sum(array_map(fn ($weight) => $weight ** 2, $vector)));
        $targetNorm = $norm($target);
        if ($targetNorm === 0.0) {
            return [];
        }

        $results = [];
        foreach ($wisatas as $wisata) {
            if ($wisata->id === $referensiId) {
                continue;
            }
            $vector = $weights($documents[$wisata->id]);
            $dot = 0.0;
            foreach (array_intersect_key($vector, $target) as $word => $weight) {
                $dot += $weight * $target[$word];
            }
            if ($dot > 0) {
                $results[] = ['wisata' => $wisata, 'skor' => $dot / ($targetNorm * $norm($vector))];
            }
        }

        usort($results, static fn ($a, $b) => ($b['skor'] <=> $a['skor']) ?: ($a['wisata']->id <=> $b['wisata']->id));

        return array_slice($results, 0, 10);
    }

    private function tokens(string $text): array
    {
        $words = preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($text), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return array_count_values(array_filter($words, static fn ($word) =>
            mb_strlen($word) > 1 && !in_array($word, [
                'di', 'ke', 'dan', 'yang', 'dari', 'dengan', 'untuk', 'ini', 'itu', 'ada',
                'bisa', 'juga', 'pada', 'seperti', 'sebuah', 'wisata', 'tempat',
            ], true)
        ));
    }
}
