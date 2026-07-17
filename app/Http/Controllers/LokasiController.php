<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    /**
     * Display a listing of lokasi (non-deleted).
     */
    public function index()
    {
        $lokasis = Lokasi::orderBy('nama_lokasi')->get();
        return view('pages.admin.lokasi.index', compact('lokasis'));
    }

    /**
     * Store a newly created lokasi.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'aktif'       => 'nullable|in:Y,N',
        ], [
            'nama_lokasi.required' => 'Nama lokasi wajib diisi.',
            'nama_lokasi.max'      => 'Nama lokasi maksimal 255 karakter.',
        ]);

        Lokasi::create([
            'nama_lokasi' => $request->nama_lokasi,
            'aktif'       => $request->aktif ?? 'Y',
        ]);

        return redirect()
            ->route('admin.lokasi.index')
            ->with('success', 'Lokasi berhasil ditambahkan!');
    }

    /**
     * Update the specified lokasi.
     */
    public function update(Request $request, Lokasi $lokasi)
    {
        $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'aktif'       => 'nullable|in:Y,N',
        ], [
            'nama_lokasi.required' => 'Nama lokasi wajib diisi.',
            'nama_lokasi.max'      => 'Nama lokasi maksimal 255 karakter.',
        ]);

        $lokasi->update([
            'nama_lokasi' => $request->nama_lokasi,
            'aktif'       => $request->aktif ?? 'Y',
        ]);

        return redirect()
            ->route('admin.lokasi.index')
            ->with('success', 'Lokasi berhasil diperbarui!');
    }

    /**
     * Soft-delete the specified lokasi (tanpa kondisi).
     */
    public function destroy(Lokasi $lokasi)
    {
        $lokasi->delete();

        return redirect()
            ->route('admin.lokasi.index')
            ->with('success', 'Lokasi berhasil dihapus!');
    }
}
