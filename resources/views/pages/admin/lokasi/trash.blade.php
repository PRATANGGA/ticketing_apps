@extends('layouts.admin_layouts')

@section('title', 'Sampah — Lokasi Terhapus')

@section('content')
<div class="container mx-auto p-10">
    {{-- Header --}}
    <div class="flex items-center mb-6">
        <div>
            <h1 class="text-3xl font-semibold">Tempat Sampah Lokasi</h1>
            <p class="text-sm text-gray-500 mt-1">Lokasi yang dihapus dapat dipulihkan atau dihapus permanen.</p>
        </div>
        <a href="{{ route('admin.lokasi.index') }}" class="btn btn-ghost btn-sm gap-2 ml-auto">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Lokasi
        </a>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-error mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Search --}}
    <div class="bg-white rounded-box p-4 shadow-xs mb-4">
        <form method="GET" action="{{ route('admin.lokasi.trash') }}" class="flex gap-3 items-end">
            <div class="form-control flex-1">
                <label class="label"><span class="label-text font-medium">Cari Lokasi Terhapus</span></label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama lokasi..." class="input input-bordered w-full" />
            </div>
            <button type="submit" class="btn btn-primary">Cari</button>
            @if(request('search'))
                <a href="{{ route('admin.lokasi.trash') }}" class="btn btn-ghost">Reset</a>
            @endif
        </form>
    </div>

    {{-- Trash Table --}}
    <div class="overflow-x-auto rounded-box bg-white p-5 shadow-xs">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Lokasi</th>
                    <th class="text-center">Aktif</th>
                    <th>Dihapus Pada</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($lokasis as $index => $lokasi)
                <tr class="opacity-70">
                    <th>{{ $index + 1 }}</th>
                    <td class="font-medium text-gray-500">{{ $lokasi->nama_lokasi }}</td>
                    <td class="text-center">
                        @if($lokasi->aktif === 'Y')
                            <span class="badge badge-success badge-sm">Aktif</span>
                        @else
                            <span class="badge badge-ghost badge-sm">Tidak Aktif</span>
                        @endif
                    </td>
                    <td class="text-sm text-gray-500">
                        {{ \Carbon\Carbon::parse($lokasi->deleted_at)->format('d M Y, H:i') }}
                    </td>
                    <td class="flex gap-2">
                        {{-- Restore --}}
                        <form action="{{ route('admin.lokasi.restore', $lokasi->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                Pulihkan
                            </button>
                        </form>

                        {{-- Force Delete --}}
                        <form action="{{ route('admin.lokasi.force-delete', $lokasi->id) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus permanen lokasi \"{{ $lokasi->nama_lokasi }}\"? Tindakan ini tidak dapat dibatalkan!')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-error gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                Hapus Permanen
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-gray-400 py-10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Tempat sampah kosong.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
