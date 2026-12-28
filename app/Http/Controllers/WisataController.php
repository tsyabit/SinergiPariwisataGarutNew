<?php

namespace App\Http\Controllers;

use App\Models\Tiket;
use App\Models\Wisata;
use Illuminate\Http\Request;

class WisataController extends Controller
{
    public function index(Request $request)
    {
        $query = Wisata::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereLike('nama_wisata', "%{$search}%")
                    ->orWhereLike('lokasi', "%{$search}%")
                    ->orWhereLike('deskripsi', "%{$search}%");
            });
        }

        if ($request->harga === 'murah') {
            $query->where('harga_tiket', '<=', 25000);
        } elseif ($request->harga === 'sedang') {
            $query->whereBetween('harga_tiket', [26000, 50000]);
        } elseif ($request->harga === 'mahal') {
            $query->where('harga_tiket', '>', 50000);
        }

        $wisatas = $query->latest()->get();

        return view('wisata.index', compact('wisatas'));
    }

    public function dashboard(Request $request)
    {
        $isAdmin = session('user_role') === 'admin';
        $userId = (int) session('user_id');

        $baseQuery = Wisata::query();
        if (!$isAdmin) {
            $baseQuery->where('wisatawan_id', $userId);
        } else {
            $baseQuery->with('wisatawan');
        }

        $query = clone $baseQuery;

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereLike('nama_wisata', "%{$search}%")
                    ->orWhereLike('lokasi', "%{$search}%");
            });
        }

        $wisatas = $query->latest()->get();
        $totalWisata = (clone $baseQuery)->count();
        $rataHarga = (int) round((clone $baseQuery)->avg('harga_tiket') ?? 0);

        return view('role.pemilik-wisata', compact('wisatas', 'totalWisata', 'rataHarga', 'isAdmin'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_wisata' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga_tiket' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $gambar = null;

        if ($request->hasFile('gambar')) {
            $gambar = $this->uploadGambar($request->file('gambar'));
        }

        $wisata = Wisata::create([
            'wisatawan_id' => session('user_id'),
            'nama_wisata' => $validated['nama_wisata'],
            'lokasi' => $validated['lokasi'],
            'deskripsi' => $validated['deskripsi'],
            'harga_tiket' => $validated['harga_tiket'],
            'gambar' => $gambar,
        ]);

        Tiket::create([
            'nama_tiket' => $wisata->nama_wisata,
            'lokasi' => $wisata->lokasi,
            'harga' => $wisata->harga_tiket,
            'stok' => 100,
            'gambar' => $wisata->gambar,
            'deskripsi' => $wisata->deskripsi,
        ]);

        return redirect()->route('pemilik-wisata.dashboard')
            ->with('success', 'Destinasi wisata dan tiket berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $wisata = Wisata::findOrFail($id);
        $this->authorizeOwner($wisata);

        return view('role.edit-wisata', compact('wisata'));
    }

    public function update(Request $request, $id)
    {
        $wisata = Wisata::findOrFail($id);
        $this->authorizeOwner($wisata);

        $validated = $request->validate([
            'nama_wisata' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga_tiket' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $oldNama = $wisata->nama_wisata;
        $oldLokasi = $wisata->lokasi;

        $data = [
            'nama_wisata' => $validated['nama_wisata'],
            'lokasi' => $validated['lokasi'],
            'deskripsi' => $validated['deskripsi'],
            'harga_tiket' => $validated['harga_tiket'],
        ];

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($wisata->gambar);
            $data['gambar'] = $this->uploadGambar($request->file('gambar'));
        }

        $wisata->update($data);

        Tiket::where('nama_tiket', $oldNama)
            ->where('lokasi', $oldLokasi)
            ->update([
                'nama_tiket' => $wisata->nama_wisata,
                'lokasi' => $wisata->lokasi,
                'harga' => $wisata->harga_tiket,
                'gambar' => $wisata->gambar,
                'deskripsi' => $wisata->deskripsi,
            ]);

        return redirect()->route('pemilik-wisata.dashboard')
            ->with('success', 'Destinasi wisata berhasil diperbarui.');
    }

    public function delete($id)
    {
        $wisata = Wisata::findOrFail($id);
        $this->authorizeOwner($wisata);

        $this->hapusGambar($wisata->gambar);

        Tiket::where('nama_tiket', $wisata->nama_wisata)
            ->where('lokasi', $wisata->lokasi)
            ->delete();

        $wisata->delete();

        return redirect()->route('pemilik-wisata.dashboard')
            ->with('success', 'Destinasi wisata berhasil dihapus.');
    }

    private function authorizeOwner(Wisata $wisata): void
    {
        if (session('user_role') === 'admin') {
            return;
        }

        abort_unless(
            (int) $wisata->wisatawan_id === (int) session('user_id'),
            403,
            'Anda tidak berhak mengelola destinasi wisata milik pengelola lain.'
        );
    }

    private function uploadGambar($file): string
    {
        $directory = public_path('gambar_wisata');
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
        $file->move($directory, $filename);

        return '/gambar_wisata/' . $filename;
    }

    private function hapusGambar(?string $path): void
    {
        if ($path && !str_starts_with($path, 'http')) {
            $fullPath = public_path(ltrim($path, '/'));
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }
    }
}
