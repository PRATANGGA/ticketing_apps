@extends('layouts.admin_layouts')

@section('title', 'Sampah — Event Terhapus')

@section('content')
<div class="container mx-auto">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <h1 class="text-3xl font-semibold">Tempat Sampah</h1>
            <p class="text-sm text-gray-500 mt-1">Event yang dihapus dapat dipulihkan atau dihapus permanen.</p>
        </div>
        <a href="{{ route('admin.events.index') }}" class="btn btn-ghost btn-sm gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Event
        </a>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success shadow-lg mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Search --}}
    <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
        <form method="GET" action="{{ route('admin.events.trash') }}" class="flex gap-3 items-end">
            <div class="form-control flex-1">
                <label class="label">
                    <span class="label-text font-medium">Cari Event Terhapus</span>
                </label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari judul atau lokasi..."
                       class="input input-bordered w-full" />
            </div>
            <button type="submit" class="btn btn-primary">Cari</button>
            @if(request('search'))
                <a href="{{ route('admin.events.trash') }}" class="btn btn-ghost">Reset</a>
            @endif
        </form>
    </div>

    {{-- Trash Table --}}
    <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
        <table class="table table-zebra w-full">
            <thead>
                <tr class="bg-gray-50">
                    <th class="w-16">No</th>
                    <th class="w-20">Gambar</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Dihapus Pada</th>
                    <th class="w-40">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $index => $event)
                    <tr class="opacity-75">
                        <td>{{ $events->firstItem() + $index }}</td>
                        <td>
                            <div class="avatar">
                                <div class="w-16 h-16 rounded-lg grayscale">
                                    <img src="{{ $event->image_url }}" alt="{{ $event->judul }}" class="object-cover" />
                                </div>
                            </div>
                        </td>
                        <td class="font-medium text-gray-500">{{ $event->judul }}</td>
                        <td>
                            @if($event->kategori)
                                <span class="badge badge-outline badge-sm">{{ $event->kategori->nama }}</span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td>
                            @if($event->lokasi)
                                <span>{{ $event->lokasi->nama }}</span>
                                @if($event->lokasi->kota)
                                    <br><span class="text-xs text-gray-400">{{ $event->lokasi->kota }}</span>
                                @endif
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap text-sm text-gray-500">
                            {{ \Carbon\Carbon::parse($event->deleted_at)->format('d M Y, H:i') }}
                        </td>
                        <td>
                            <div class="flex gap-1">
                                {{-- Restore --}}
                                <form action="{{ route('admin.events.restore', $event->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="btn btn-xs btn-success gap-1" title="Pulihkan">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                        </svg>
                                        Pulihkan
                                    </button>
                                </form>

                                {{-- Force Delete --}}
                                <form action="{{ route('admin.events.force-delete', $event->id) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Hapus permanen event \"{{ $event->judul }}\"? Tindakan ini tidak dapat dibatalkan!')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-error gap-1" title="Hapus Permanen">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Hapus Permanen
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-12">
                            <div class="flex flex-col items-center gap-2 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                <p class="font-medium">Tempat sampah kosong</p>
                                <a href="{{ route('admin.events.index') }}" class="btn btn-xs btn-ghost">Kembali ke Event</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($events->hasPages())
        <div class="mt-6 flex justify-center">
            {{ $events->links() }}
        </div>
    @endif
</div>
@endsection
