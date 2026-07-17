<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventFormRequest;
use App\Models\Event;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Tiket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    /**
     * Display a listing of events for admin management.
     */
    public function index(Request $request)
    {
        $query = Event::with(['kategori', 'lokasi', 'tikets']);

        // Filter by kategori_id
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->get('kategori_id'));
        }

        // Filter by lokasi_id
        if ($request->filled('lokasi_id')) {
            $query->where('lokasi_id', $request->get('lokasi_id'));
        }

        // Search by judul OR lokasi name
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhereHas('lokasi', function ($lq) use ($search) {
                      $lq->where('nama', 'like', "%{$search}%")
                         ->orWhere('kota', 'like', "%{$search}%");
                  });
            });
        }

        // Sort by tanggal_waktu
        $sort = $request->get('sort', 'desc');
        $query->orderBy('tanggal_waktu', $sort);

        // Paginate
        $events = $query->paginate(10)->withQueryString();

        // Get all categories and locations for filter dropdowns
        $kategoris = Kategori::all();
        $lokasis   = Lokasi::orderBy('nama_lokasi')->get();

        return view('pages.admin.events.index', compact('events', 'kategoris', 'lokasis'));
    }

    /**
     * Show the trash (soft-deleted events).
     */
    public function trash(Request $request)
    {
        $query = Event::onlyTrashed()->with(['kategori', 'lokasi']);

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhereHas('lokasi', function ($lq) use ($search) {
                      $lq->where('nama', 'like', "%{$search}%")
                         ->orWhere('kota', 'like', "%{$search}%");
                  });
            });
        }

        $events = $query->orderBy('deleted_at', 'desc')->paginate(10)->withQueryString();

        return view('pages.admin.events.trash', compact('events'));
    }

    /**
     * Restore a soft-deleted event.
     */
    public function restore($id)
    {
        $event = Event::onlyTrashed()->findOrFail($id);
        $event->restore();

        return redirect()
            ->route('admin.events.trash')
            ->with('success', 'Event berhasil dipulihkan!');
    }

    /**
     * Permanently delete a soft-deleted event.
     */
    public function forceDelete($id)
    {
        $event = Event::onlyTrashed()->findOrFail($id);

        // Delete image from storage if it's not the default
        if ($event->gambar && $event->gambar !== 'konser.jpg' && Storage::disk('public')->exists($event->gambar)) {
            Storage::disk('public')->delete($event->gambar);
        }

        $event->forceDelete();

        return redirect()
            ->route('admin.events.trash')
            ->with('success', 'Event berhasil dihapus permanen!');
    }

    /**
     * Show the form for creating a new event.
     */
    public function create()
    {
        $kategoris = Kategori::all();
        $lokasis   = Lokasi::orderBy('nama_lokasi')->get();

        return view('pages.admin.events.create', compact('kategoris', 'lokasis'));
    }

    /**
     * Store a newly created event in storage.
     */
    public function store(EventFormRequest $request)
    {
        // Handle image upload
        $gambar = 'konser.jpg';
        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->store('events', 'public');
        }

        // Create event
        $event = Event::create([
            'user_id'       => auth()->id(),
            'kategori_id'   => $request->kategori_id,
            'lokasi_id'     => $request->lokasi_id,
            'judul'         => $request->judul,
            'deskripsi'     => $request->deskripsi,
            'gambar'        => $gambar,
            'tanggal_waktu' => $request->tanggal_waktu,
        ]);

        // Create tickets
        foreach ($request->tikets as $tiketData) {
            $event->tikets()->create([
                'tipe'  => $tiketData['tipe'],
                'harga' => $tiketData['harga'],
                'stok'  => $tiketData['stok'],
            ]);
        }

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified event.
     */
    public function edit(Event $event)
    {
        $kategoris = Kategori::all();
        $lokasis   = Lokasi::orderBy('nama_lokasi')->get();
        $event->load('tikets');
        $hasSales = $event->hasSales();

        return view('pages.admin.events.edit', compact('event', 'kategoris', 'lokasis', 'hasSales'));
    }

    /**
     * Update the specified event in storage.
     */
    public function update(EventFormRequest $request, Event $event)
    {
        $hasSales = $event->hasSales();

        // If event has sales and tanggal_waktu changed, return error
        if ($hasSales && $request->tanggal_waktu != $event->tanggal_waktu->format('Y-m-d\TH:i')) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Tanggal dan waktu tidak dapat diubah karena event sudah memiliki penjualan.');
        }

        // Handle image update
        $gambar = $event->gambar;
        if ($request->hasFile('gambar')) {
            // Delete old image if it's not the default
            if ($event->gambar && $event->gambar !== 'konser.jpg' && Storage::disk('public')->exists($event->gambar)) {
                Storage::disk('public')->delete($event->gambar);
            }
            $gambar = $request->file('gambar')->store('events', 'public');
        }

        // Update event
        $event->update([
            'kategori_id'   => $request->kategori_id,
            'lokasi_id'     => $request->lokasi_id,
            'judul'         => $request->judul,
            'deskripsi'     => $request->deskripsi,
            'gambar'        => $gambar,
            'tanggal_waktu' => $hasSales ? $event->tanggal_waktu : $request->tanggal_waktu,
        ]);

        // Handle tickets
        $existingTicketIds = $event->tikets()->pluck('id')->toArray();
        $submittedTicketIds = [];

        foreach ($request->tikets as $tiketData) {
            if (!empty($tiketData['id'])) {
                // Update existing ticket
                $tiket = Tiket::find($tiketData['id']);
                if ($tiket && $tiket->event_id === $event->id) {
                    $tiket->update([
                        'tipe'  => $tiketData['tipe'],
                        'harga' => $tiketData['harga'],
                        'stok'  => $tiketData['stok'],
                    ]);
                    $submittedTicketIds[] = $tiket->id;
                }
            } else {
                // Create new ticket
                $newTiket = $event->tikets()->create([
                    'tipe'  => $tiketData['tipe'],
                    'harga' => $tiketData['harga'],
                    'stok'  => $tiketData['stok'],
                ]);
                $submittedTicketIds[] = $newTiket->id;
            }
        }

        // Delete removed tickets (only if they haven't been sold)
        $ticketsToDelete = array_diff($existingTicketIds, $submittedTicketIds);
        foreach ($ticketsToDelete as $ticketId) {
            $tiket = Tiket::find($ticketId);
            if ($tiket && !$tiket->detailOrders()->exists()) {
                $tiket->delete();
            }
        }

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event berhasil diperbarui!');
    }

    /**
     * Soft-delete the specified event.
     */
    public function destroy(Event $event)
    {
        // Check if event has sales
        if ($event->hasSales()) {
            return redirect()
                ->route('admin.events.index')
                ->with('error', 'Event tidak dapat dihapus karena sudah memiliki penjualan tiket.');
        }

        // Soft delete — image stays in storage (can be restored)
        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event berhasil dipindahkan ke tempat sampah!');
    }

    /**
     * Display the specified event (public view).
     */
    public function show(Event $event)
    {
        // Load the event with its relationships
        $event->load(['kategori', 'lokasi', 'tikets', 'user']);

        // Get related events (same category, upcoming, max 4, exclude current)
        $relatedEvents = Event::where('kategori_id', $event->kategori_id)
            ->where('id', '!=', $event->id)
            ->upcoming()
            ->with(['kategori', 'lokasi', 'tikets'])
            ->limit(4)
            ->get()
            ->map(function ($e) {
                $e->tikets_min_harga = $e->tikets->min('harga') ?? 0;
                return $e;
            });

        return view('events.show', [
            'event'         => $event,
            'relatedEvents' => $relatedEvents,
        ]);
    }
}
