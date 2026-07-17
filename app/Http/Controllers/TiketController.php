<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Tiket;
use Illuminate\Http\Request;

class TiketController extends Controller
{
    /**
     * Display a listing of all tikets, with optional filter by event.
     */
    public function index(Request $request)
    {
        $events = Event::orderBy('judul')->get();

        $query = Tiket::with('event');

        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        $tikets = $query->latest()->paginate(10)->withQueryString();

        return view('pages.admin.tikets.index', compact('tikets', 'events'));
    }

    /**
     * Show the form for creating a new tiket.
     */
    public function create()
    {
        $events = Event::orderBy('judul')->get();

        return view('pages.admin.tikets.create', compact('events'));
    }

    /**
     * Store a newly created tiket in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'tipe'     => 'required|in:reguler,premium',
            'harga'    => 'required|numeric|min:0',
            'stok'     => 'required|integer|min:0',
        ], [
            'event_id.required' => 'Event harus dipilih.',
            'event_id.exists'   => 'Event yang dipilih tidak valid.',
            'tipe.required'     => 'Tipe tiket harus dipilih.',
            'tipe.in'           => 'Tipe tiket harus reguler atau premium.',
            'harga.required'    => 'Harga tiket harus diisi.',
            'harga.numeric'     => 'Harga tiket harus berupa angka.',
            'harga.min'         => 'Harga tiket tidak boleh negatif.',
            'stok.required'     => 'Stok tiket harus diisi.',
            'stok.integer'      => 'Stok tiket harus berupa bilangan bulat.',
            'stok.min'          => 'Stok tiket tidak boleh negatif.',
        ]);

        Tiket::create($request->only(['event_id', 'tipe', 'harga', 'stok']));

        return redirect()->route('tikets.index')
            ->with('success', 'Tiket berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified tiket.
     */
    public function edit(Tiket $tiket)
    {
        $events = Event::orderBy('judul')->get();

        return view('pages.admin.tikets.edit', compact('tiket', 'events'));
    }

    /**
     * Update the specified tiket in storage.
     */
    public function update(Request $request, Tiket $tiket)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'tipe'     => 'required|in:reguler,premium',
            'harga'    => 'required|numeric|min:0',
            'stok'     => 'required|integer|min:0',
        ], [
            'event_id.required' => 'Event harus dipilih.',
            'event_id.exists'   => 'Event yang dipilih tidak valid.',
            'tipe.required'     => 'Tipe tiket harus dipilih.',
            'tipe.in'           => 'Tipe tiket harus reguler atau premium.',
            'harga.required'    => 'Harga tiket harus diisi.',
            'harga.numeric'     => 'Harga tiket harus berupa angka.',
            'harga.min'         => 'Harga tiket tidak boleh negatif.',
            'stok.required'     => 'Stok tiket harus diisi.',
            'stok.integer'      => 'Stok tiket harus berupa bilangan bulat.',
            'stok.min'          => 'Stok tiket tidak boleh negatif.',
        ]);

        $tiket->update($request->only(['event_id', 'tipe', 'harga', 'stok']));

        return redirect()->route('tikets.index')
            ->with('success', 'Tiket berhasil diperbarui!');
    }

    /**
     * Remove the specified tiket from storage.
     */
    public function destroy(Tiket $tiket)
    {
        $tiket->delete();

        return redirect()->route('tikets.index')
            ->with('success', 'Tiket berhasil dihapus!');
    }
}
