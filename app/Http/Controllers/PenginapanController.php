<?php

namespace App\Http\Controllers;

use App\Models\Penginapan;
use Illuminate\Http\Request;

class PenginapanController extends Controller
{
    public function index()
    {
        $penginapans = Penginapan::latest()->get();

        return view('penginapan.index', compact('penginapans'));
    }

    public function dashboard(Request $request)
    {
        $isAdmin = session('user_role') === 'admin';
        $userId = (int) session('user_id');

        $baseQuery = Penginapan::query();
        if (!$isAdmin) {
            $baseQuery->where('wisatawan_id', $userId);
        } else {
            $baseQuery->with('wisatawan');
        }

        $query = clone $baseQuery;

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereLike('nama_penginapan', "%{$search}%")
                    ->orWhereLike('lokasi', "%{$search}%");
            });
        }

        $penginapans = $query->latest()->get();
        $totalPenginapan = (clone $baseQuery)->count();
        $rataHarga = (int) round((clone $baseQuery)->avg('harga_per_malam') ?? 0);

        return view('role.pemilik-penginapan', compact('penginapans', 'totalPenginapan', 'rataHarga', 'isAdmin'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jumlah_kamar_total' => 'required|integer|min:1|max:10000',
            'nama_penginapan' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'harga_per_malam' => 'required|integer|min:0',
            'fasilitas' => 'required|string',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $gambar = null;
        if ($request->hasFile('gambar')) {
            $gambar = $this->uploadGambar($request->file('gambar'));
        }

        Penginapan::create([
            'wisatawan_id' => session('user_id'),
            'jumlah_kamar_total' => $validated['jumlah_kamar_total'],
            'nama_penginapan' => $validated['nama_penginapan'],
            'lokasi' => $validated['lokasi'],
            'harga_per_malam' => $validated['harga_per_malam'],
            'fasilitas' => $validated['fasilitas'],
            'deskripsi' => $validated['deskripsi'],
            'gambar' => $gambar,
        ]);

        return redirect()->route('pemilik-penginapan.dashboard')
            ->with('success', 'Penginapan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $penginapan = Penginapan::findOrFail($id);
        $this->authorizeOwner($penginapan);

        return view('role.edit-penginapan', compact('penginapan'));
    }

    public function update(Request $request, $id)
    {
        $penginapan = Penginapan::findOrFail($id);
        $this->authorizeOwner($penginapan);

        $validated = $request->validate([
            'jumlah_kamar_total' => 'required|integer|min:1|max:10000',
            'nama_penginapan' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'harga_per_malam' => 'required|integer|min:0',
            'fasilitas' => 'required|string',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'jumlah_kamar_total' => $validated['jumlah_kamar_total'],
            'nama_penginapan' => $validated['nama_penginapan'],
            'lokasi' => $validated['lokasi'],
            'harga_per_malam' => $validated['harga_per_malam'],
            'fasilitas' => $validated['fasilitas'],
            'deskripsi' => $validated['deskripsi'],
        ];

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($penginapan->gambar);
            $data['gambar'] = $this->uploadGambar($request->file('gambar'));
        }

        $penginapan->update($data);

        return redirect()->route('pemilik-penginapan.dashboard')
            ->with('success', 'Penginapan berhasil diperbarui.');
    }

    public function delete($id)
    {
        $penginapan = Penginapan::findOrFail($id);
        $this->authorizeOwner($penginapan);

        $this->hapusGambar($penginapan->gambar);
        $penginapan->delete();

        return redirect()->route('pemilik-penginapan.dashboard')
            ->with('success', 'Penginapan berhasil dihapus.');
    }

    private function authorizeOwner(Penginapan $penginapan): void
    {
        if (session('user_role') === 'admin') {
            return;
        }

        abort_unless(
            (int) $penginapan->wisatawan_id === (int) session('user_id'),
            403,
            'Anda tidak berhak mengelola penginapan milik pengelola lain.'
        );
    }

    private function uploadGambar($file): string
    {
        $directory = public_path('gambar_penginapan');
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
        $file->move($directory, $filename);

        return '/gambar_penginapan/' . $filename;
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
