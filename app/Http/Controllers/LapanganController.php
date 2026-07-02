<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use Illuminate\Http\Request;

class LapanganController extends Controller
{
    // Menampilkan halaman utama daftar lapangan
    public function index()
    {
        $lapangans = Lapangan::latest()->get();
        return view('lapangan.index', compact('lapangans'));
    }

    // Menampilkan formulir tambah lapangan baru
    public function create()
    {
        return view('lapangan.create');
    }

    // Menyimpan data lapangan baru ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lapangan' => 'required|string|max:255',
            'tipe' => 'required|in:Indoor,Outdoor',
            'harga_per_jam' => 'required|numeric|min:0',
        ]);

        Lapangan::create($validated);

        return redirect()->route('lapangan.index')
            ->with('success', 'Lapangan baru berhasil ditambahkan!');
    }

    // Menampilkan formulir edit lapangan
    public function edit(Lapangan $lapangan)
    {
        return view('lapangan.edit', compact('lapangan'));
    }

    // Memperbarui data lapangan di database
    public function update(Request $request, Lapangan $lapangan)
    {
        $validated = $request->validate([
            'nama_lapangan' => 'required|string|max:255',
            'tipe' => 'required|in:Indoor,Outdoor',
            'harga_per_jam' => 'required|numeric|min:0',
        ]);

        $lapangan->update($validated);

        return redirect()->route('lapangan.index')
            ->with('success', 'Data lapangan berhasil diperbarui!');
    }

    // Menghapus data lapangan dari database
    public function destroy(Lapangan $lapangan)
    {
        $lapangan->delete();

        return redirect()->route('lapangan.index')
            ->with('success', 'Lapangan berhasil dihapus dari sistem.');
    }
}
