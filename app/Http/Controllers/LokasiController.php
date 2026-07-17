<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    /**
     * Display a listing of lokasi (admin dashboard page).
     */
    public function index()
    {
        $lokasis = Lokasi::orderBy('nama')->get();
        return view('pages.admin.lokasi.index', compact('lokasis'));
    }

    /**
     * Store a newly created lokasi.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'   => 'required|string|max:255',
            'alamat' => 'nullable|string|max:500',
            'kota'   => 'nullable|string|max:100',
        ], [
            'nama.required' => 'Nama lokasi wajib diisi.',
            'nama.max'      => 'Nama lokasi maksimal 255 karakter.',
            'alamat.max'    => 'Alamat maksimal 500 karakter.',
            'kota.max'      => 'Kota maksimal 100 karakter.',
        ]);

        Lokasi::create($request->only('nama', 'alamat', 'kota'));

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
            'nama'   => 'required|string|max:255',
            'alamat' => 'nullable|string|max:500',
            'kota'   => 'nullable|string|max:100',
        ], [
            'nama.required' => 'Nama lokasi wajib diisi.',
            'nama.max'      => 'Nama lokasi maksimal 255 karakter.',
            'alamat.max'    => 'Alamat maksimal 500 karakter.',
            'kota.max'      => 'Kota maksimal 100 karakter.',
        ]);

        $lokasi->update($request->only('nama', 'alamat', 'kota'));

        return redirect()
            ->route('admin.lokasi.index')
            ->with('success', 'Lokasi berhasil diperbarui!');
    }

    /**
     * Remove the specified lokasi.
     */
    public function destroy(Lokasi $lokasi)
    {
        // Check if lokasi is being used by any events
        if ($lokasi->events()->exists()) {
            return redirect()
                ->route('admin.lokasi.index')
                ->with('error', 'Lokasi tidak dapat dihapus karena masih digunakan oleh event.');
        }

        $lokasi->delete();

        return redirect()
            ->route('admin.lokasi.index')
            ->with('success', 'Lokasi berhasil dihapus!');
    }
}
