<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UlasanKatalogService
{
    public function ringkasan(Builder $query, string $table, string $key): Builder
    {
        $modelTable = $query->getModel()->getTable();
        $query->select("$modelTable.*");

        if (Schema::hasTable($table)) {
            $summary = DB::table($table)
                ->selectRaw("$key, COUNT(*) AS jumlah_ulasan, AVG(rating) AS rata_rata_rating")
                ->groupBy($key);

            $query->leftJoinSub($summary, 'ringkasan_ulasan', "ringkasan_ulasan.$key", '=', "$modelTable.id")
                ->addSelect('ringkasan_ulasan.jumlah_ulasan', 'ringkasan_ulasan.rata_rata_rating');
        }

        return $query;
    }

    public function daftar(string $table, string $key, int $id): array
    {
        $query = DB::table($table)->where($key, $id);
        $summary = (clone $query)->selectRaw('COUNT(*) AS jumlah, AVG(rating) AS rata_rata')->first();

        return [
            'success' => true,
            'jumlah' => (int) $summary->jumlah,
            'rata_rata' => round((float) $summary->rata_rata, 1),
            'data' => $query->join('wisatawans', 'wisatawans.id', '=', "$table.wisatawan_id")
                ->select("$table.id", 'rating', 'ulasan', "$table.updated_at", 'wisatawans.nama')
                ->orderByDesc("$table.updated_at")->orderByDesc("$table.id")->paginate(10),
        ];
    }

    public function punyaTransaksiLunas(int $owner, string $jenis, int $id): bool
    {
        return DB::table('detail_transaksis as detail')
            ->join('transaksis as transaksi', 'transaksi.id', '=', 'detail.transaksi_id')
            ->where('transaksi.wisatawan_id', $owner)
            ->where('transaksi.status_pembayaran', 'Lunas')
            ->where('detail.jenis_item', $jenis)
            ->where('detail.item_id', $id)
            ->exists();
    }

    public function simpan(string $table, string $key, int $id, int $owner, array $data): void
    {
        $now = now();
        DB::table($table)->upsert([[
            $key => $id,
            'wisatawan_id' => $owner,
            'rating' => $data['rating'],
            'ulasan' => $data['ulasan'] ?? '',
            'created_at' => $now,
            'updated_at' => $now,
        ]], [$key, 'wisatawan_id'], ['rating', 'ulasan', 'updated_at']);
    }
}
