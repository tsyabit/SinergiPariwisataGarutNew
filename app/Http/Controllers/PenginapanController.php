<?php

namespace App\Http\Controllers;

use App\Models\Penginapan;
use Illuminate\Http\Request;

class PenginapanController extends Controller
{
    public function index()
    {
        $penginapans = Penginapan::all();

        return view('penginapan.index', compact('penginapans'));
    }

    public function store(Request $request)
{
    $request->validate([
        'nama_penginapan' => 'required',
        'lokasi' => 'required',
        'harga_per_malam' => 'required',
        'fasilitas' => 'required',
        'deskripsi' => 'required',
        'gambar' => 'required|image',
    ]);

    $file = $request->file('gambar');

    $filename = time() . '_' . $file->getClientOriginalName();

    $file->move(public_path('gambar_penginapan'), $filename);

    Penginapan::create([
        'nama_penginapan' => $request->nama_penginapan,
        'lokasi' => $request->lokasi,
        'harga_per_malam' => $request->harga_per_malam,
        'fasilitas' => $request->fasilitas,
        'deskripsi' => $request->deskripsi,
        'gambar' => '/gambar_penginapan/' . $filename,
    ]);

    return redirect('/pemilik-penginapan')
        ->with('success', 'Penginapan berhasil ditambahkan.');
    }

    public function edit($id)
{
    $penginapan = Penginapan::findOrFail($id);

    return view('role.edit-penginapan', compact('penginapan'));
}

public function update(Request $request, $id)
{
    $penginapan = Penginapan::findOrFail($id);

    $data = [
        'nama_penginapan' => $request->nama_penginapan,
        'lokasi' => $request->lokasi,
        'harga_per_malam' => $request->harga_per_malam,
        'fasilitas' => $request->fasilitas,
        'deskripsi' => $request->deskripsi,
    ];

    if ($request->hasFile('gambar')) {

        $file = $request->file('gambar');

        $filename = time().'_'.$file->getClientOriginalName();

        $file->move(public_path('gambar_penginapan'), $filename);

        $data['gambar'] = '/gambar_penginapan/'.$filename;
    }

    $penginapan->update($data);

    return redirect('/penginapan')
        ->with('success', 'Penginapan berhasil diupdate.');
}

public function delete($id)
{
    $penginapan = Penginapan::findOrFail($id);

    $penginapan->delete();

    return redirect('/penginapan')
        ->with('success', 'Penginapan berhasil dihapus.');
}

}