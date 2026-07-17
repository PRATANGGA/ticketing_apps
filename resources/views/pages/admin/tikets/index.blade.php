@extends('layouts.admin_layouts')

@section('title', 'Manajemen Tiket')

@section('content')
<div class="container mx-auto p-10">

    {{-- Header --}}
    <div class="flex items-center mb-6">
        <h1 class="text-3xl font-semibold">Manajemen Tiket</h1>
        <a href="{{ route('tikets.create') }}" id="btn-tambah-tiket" class="btn btn-primary ml-auto">
            + Tambah Tiket
        </a>
    </div>

    {{-- Filter per Event --}}
    <form method="GET" action="{{ route('tikets.index') }}" class="mb-5 flex flex-wrap gap-3 items-center">
        <select name="event_id" id="filter-event" class="select select-bordered w-72">
            <option value="">— Semua Event —</option>
            @foreach($events as $event)
                <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                    {{ $event->judul ?? $event->nama }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline">Filter</button>
        @if(request('event_id'))
            <a href="{{ route('tikets.index') }}" class="btn btn-ghost text-gray-500">Reset</a>
        @endif
        <span class="ml-auto text-sm text-gray-500">
            Total: <strong>{{ $tikets->total() }}</strong> tiket
        </span>
    </form>

    {{-- Table --}}
    <div class="overflow-x-auto rounded-box bg-white p-5 shadow-xs">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Event</th>
                    <th>Tipe</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tikets as $index => $tiket)
                <tr class="hover:bg-gray-50 transition-colors">
                    <th>{{ $tikets->firstItem() + $index }}</th>
                    <td class="font-medium">
                        {{ $tiket->event->judul ?? $tiket->event->nama ?? '—' }}
                    </td>
                    <td>
                        @if($tiket->tipe === 'premium')
                            <span class="badge badge-secondary badge-sm">Premium</span>
                        @else
                            <span class="badge badge-info badge-sm">Reguler</span>
                        @endif
                    </td>
                    <td class="font-semibold text-gray-800">
                        Rp {{ number_format($tiket->harga, 0, ',', '.') }}
                    </td>
                    <td>
                        @if($tiket->stok > 10)
                            <span class="badge badge-success badge-sm">{{ $tiket->stok }} tersisa</span>
                        @elseif($tiket->stok > 0)
                            <span class="badge badge-warning badge-sm">{{ $tiket->stok }} tersisa</span>
                        @else
                            <span class="badge badge-error badge-sm">Habis</span>
                        @endif
                    </td>
                    <td class="text-sm text-gray-500">
                        {{ $tiket->created_at->format('d M Y') }}
                    </td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('tikets.edit', $tiket) }}"
                               class="btn btn-sm btn-primary">Edit</a>
                            <button class="btn btn-sm bg-red-500 hover:bg-red-600 text-white border-none"
                                    onclick="openDeleteModal({{ $tiket->id }}, '{{ addslashes($tiket->event->judul ?? $tiket->event->nama ?? '') }}', '{{ ucfirst($tiket->tipe) }}')">
                                Hapus
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-16 text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 mx-auto mb-3 opacity-30" viewBox="0 0 24 24">
                            <path fill="currentColor" d="M20 12c0 .55.45 1 1 1v4c0 1.1-.9 2-2 2H5c-1.1 0-2-.9-2-2v-4c.55 0 1-.45 1-1s-.45-1-1-1V7c0-1.1.9-2 2-2h14c1.1 0 2 .9 2 2v4c-.55 0-1 .45-1 1m-1-1.42c-.6.35-1 1-1 1.42s.4 1.07 1 1.42V17H5v-3.58c.6-.35 1-1 1-1.42s-.4-1.07-1-1.42V7h14z"/>
                        </svg>
                        <p class="text-base font-medium">Belum ada tiket</p>
                        <p class="text-sm">Tambahkan tiket baru untuk mulai berjualan.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        @if($tikets->hasPages())
            <div class="mt-4 flex justify-end">
                {{ $tikets->links() }}
            </div>
        @endif
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<dialog id="delete_modal" class="modal">
    <form method="POST" id="delete_form" class="modal-box">
        @csrf
        @method('DELETE')
        <h3 class="text-lg font-bold mb-1">Hapus Tiket</h3>
        <p class="text-gray-600 mb-1">
            Anda akan menghapus tiket <strong id="delete_tiket_label"></strong>.
        </p>
        <p class="text-sm text-red-500">Aksi ini tidak dapat dibatalkan.</p>
        <div class="modal-action">
            <button class="btn btn-error" type="submit">Ya, Hapus</button>
            <button class="btn btn-ghost" type="button" onclick="delete_modal.close()">Batal</button>
        </div>
    </form>
</dialog>

<script>
    function openDeleteModal(id, eventName, tipe) {
        const form = document.getElementById('delete_form');
        form.action = `{{ url('/admin/tikets') }}/${id}`;
        document.getElementById('delete_tiket_label').textContent = `${tipe} — ${eventName}`;
        delete_modal.showModal();
    }
</script>
@endsection
