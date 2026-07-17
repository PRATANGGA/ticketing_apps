@extends('layouts.admin_layouts')

@section('title', 'Manajemen Event')

@section('content')
<div class="container mx-auto">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <h1 class="text-3xl font-semibold">Manajemen Event</h1>
        <div class="flex gap-2">
            {{-- Trash link with count --}}
            @php $trashedCount = \App\Models\Event::onlyTrashed()->count(); @endphp
            @if($trashedCount > 0)
                <a href="{{ route('admin.events.trash') }}" class="btn btn-ghost btn-sm gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Sampah
                    <span class="badge badge-error badge-sm">{{ $trashedCount }}</span>
                </a>
            @endif
            <a href="{{ route('admin.events.create') }}" class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Event
            </a>
        </div>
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

    @if(session('error'))
        <div class="alert alert-error shadow-lg mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Filter Form --}}
    <div class="bg-white rounded-lg shadow-sm p-5 mb-6">
        <form method="GET" action="{{ route('admin.events.index') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
            {{-- Search --}}
            <div class="form-control lg:col-span-2">
                <label class="label">
                    <span class="label-text font-medium">Cari Event</span>
                </label>
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari judul atau lokasi..."
                           class="input input-bordered w-full pr-10" />
                    @if(request('search'))
                        <a href="{{ route('admin.events.index', array_merge(request()->except('search', 'page'))) }}"
                           class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </a>
                    @endif
                </div>
            </div>

            {{-- Kategori Filter --}}
            <div class="form-control">
                <label class="label">
                    <span class="label-text font-medium">Kategori</span>
                </label>
                <select name="kategori_id" class="select select-bordered w-full">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Lokasi Filter --}}
            <div class="form-control">
                <label class="label">
                    <span class="label-text font-medium">Lokasi</span>
                </label>
                <select name="lokasi_id" class="select select-bordered w-full">
                    <option value="">Semua Lokasi</option>
                    @foreach($lokasis as $lokasi)
                        <option value="{{ $lokasi->id }}" {{ request('lokasi_id') == $lokasi->id ? 'selected' : '' }}>
                            {{ $lokasi->nama }}{{ $lokasi->kota ? ' — ' . $lokasi->kota : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Sort + Button --}}
            <div class="flex gap-2 items-end">
                <div class="form-control flex-1">
                    <label class="label">
                        <span class="label-text font-medium">Urutkan</span>
                    </label>
                    <select name="sort" class="select select-bordered w-full">
                        <option value="desc" {{ request('sort', 'desc') == 'desc' ? 'selected' : '' }}>Terbaru</option>
                        <option value="asc"  {{ request('sort') == 'asc' ? 'selected' : '' }}>Terlama</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                </button>
                <a href="{{ route('admin.events.index') }}" class="btn btn-ghost">Reset</a>
            </div>
        </form>

        {{-- Active filters indicator --}}
        @if(request('search') || request('kategori_id') || request('lokasi_id'))
            <div class="flex items-center gap-2 mt-3 pt-3 border-t text-sm text-gray-500">
                <span>Filter aktif:</span>
                @if(request('search'))
                    <span class="badge badge-outline">Cari: "{{ request('search') }}"</span>
                @endif
                @if(request('kategori_id'))
                    @php $k = $kategoris->firstWhere('id', request('kategori_id')); @endphp
                    <span class="badge badge-outline">Kategori: {{ $k?->nama }}</span>
                @endif
                @if(request('lokasi_id'))
                    @php $l = $lokasis->firstWhere('id', request('lokasi_id')); @endphp
                    <span class="badge badge-outline">Lokasi: {{ $l?->nama }}</span>
                @endif
                <span class="text-gray-400">— {{ $events->total() }} event ditemukan</span>
            </div>
        @endif
    </div>

    {{-- Events Table --}}
    <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
        <table class="table table-zebra w-full">
            <thead>
                <tr class="bg-gray-50">
                    <th class="w-16">No</th>
                    <th class="w-20">Gambar</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th class="w-32">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $index => $event)
                    <tr>
                        <td>{{ $events->firstItem() + $index }}</td>
                        <td>
                            <div class="avatar">
                                <div class="w-16 h-16 rounded-lg">
                                    <img src="{{ $event->image_url }}" alt="{{ $event->judul }}" class="object-cover" />
                                </div>
                            </div>
                        </td>
                        <td class="font-medium">{{ $event->judul }}</td>
                        <td>
                            @if($event->kategori)
                                <span class="badge badge-outline">{{ $event->kategori->nama }}</span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($event->tanggal_waktu)->format('d M Y, H:i') }}
                        </td>
                        <td>
                            @if($event->lokasi)
                                <span class="font-medium">{{ $event->lokasi->nama }}</span>
                                @if($event->lokasi->kota)
                                    <br><span class="text-xs text-gray-400">{{ $event->lokasi->kota }}</span>
                                @endif
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td>
                            @php $status = $event->status; @endphp
                            @if($status === 'Upcoming')
                                <span class="badge badge-info">Upcoming</span>
                            @elseif($status === 'Ongoing')
                                <span class="badge badge-warning">Ongoing</span>
                            @else
                                <span class="badge badge-neutral">Completed</span>
                            @endif
                        </td>
                        <td>
                            <div class="flex gap-1">
                                <a href="{{ route('events.show', $event) }}" class="btn btn-xs btn-ghost text-blue-600" title="Lihat">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </a>
                                <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-xs btn-ghost text-amber-600" title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                <form action="{{ route('admin.events.destroy', $event) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Pindahkan event \"{{ $event->judul }}\" ke tempat sampah?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-ghost text-red-600" title="Hapus">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-8">
                            <div class="flex flex-col items-center gap-2 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <p class="font-medium">
                                    @if(request('search') || request('kategori_id') || request('lokasi_id'))
                                        Tidak ada event yang cocok dengan filter.
                                    @else
                                        Belum ada event
                                    @endif
                                </p>
                                @if(request('search') || request('kategori_id') || request('lokasi_id'))
                                    <a href="{{ route('admin.events.index') }}" class="btn btn-xs btn-ghost">Reset Filter</a>
                                @else
                                    <p class="text-sm">Klik "Tambah Event" untuk membuat event baru.</p>
                                @endif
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
