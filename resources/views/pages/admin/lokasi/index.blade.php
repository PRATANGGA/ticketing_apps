@extends('layouts.admin_layouts')

@section('title', 'Manajemen Lokasi')

@section('content')
<div class="container mx-auto p-10">
    <div class="flex items-center mb-6">
        <h1 class="text-3xl font-semibold">Manajemen Lokasi</h1>
        <button class="btn btn-primary ml-auto" onclick="add_modal.showModal()">Tambah Lokasi</button>
    </div>

    {{-- Success/Error Flash --}}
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

    <div class="overflow-x-auto rounded-box bg-white p-5 shadow-xs">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Lokasi</th>
                    <th>Alamat</th>
                    <th>Kota</th>
                    <th>Jumlah Event</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($lokasis as $index => $lokasi)
                <tr>
                    <th>{{ $index + 1 }}</th>
                    <td class="font-medium">{{ $lokasi->nama }}</td>
                    <td>{{ $lokasi->alamat ?? '-' }}</td>
                    <td>{{ $lokasi->kota ?? '-' }}</td>
                    <td>
                        <span class="badge badge-ghost">{{ $lokasi->events_count ?? $lokasi->events->count() }} event</span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-primary mr-2"
                            onclick="openEditModal(this)"
                            data-id="{{ $lokasi->id }}"
                            data-nama="{{ $lokasi->nama }}"
                            data-alamat="{{ $lokasi->alamat }}"
                            data-kota="{{ $lokasi->kota }}">
                            Edit
                        </button>
                        <button class="btn btn-sm bg-red-500 text-white"
                            onclick="openDeleteModal(this)"
                            data-id="{{ $lokasi->id }}"
                            data-nama="{{ $lokasi->nama }}">
                            Hapus
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-gray-400 py-8">Belum ada lokasi tersedia. Tambah lokasi terlebih dahulu.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Add Lokasi Modal --}}
<dialog id="add_modal" class="modal">
    <form method="POST" action="{{ route('admin.lokasi.store') }}" class="modal-box">
        @csrf
        <h3 class="text-lg font-bold mb-4">Tambah Lokasi</h3>

        <div class="form-control w-full mb-4">
            <label class="label mb-1">
                <span class="label-text">Nama Lokasi <span class="text-red-500">*</span></span>
            </label>
            <input type="text" placeholder="Contoh: Gelora Bung Karno" class="input input-bordered w-full" name="nama" required />
        </div>

        <div class="form-control w-full mb-4">
            <label class="label mb-1">
                <span class="label-text">Alamat</span>
            </label>
            <input type="text" placeholder="Contoh: Jl. Pintu Satu Senayan" class="input input-bordered w-full" name="alamat" />
        </div>

        <div class="form-control w-full mb-4">
            <label class="label mb-1">
                <span class="label-text">Kota</span>
            </label>
            <input type="text" placeholder="Contoh: Jakarta" class="input input-bordered w-full" name="kota" />
        </div>

        <div class="modal-action">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <button class="btn" type="button" onclick="add_modal.close()">Batal</button>
        </div>
    </form>
</dialog>

{{-- Edit Lokasi Modal --}}
<dialog id="edit_modal" class="modal">
    <form method="POST" class="modal-box" id="edit_form">
        @csrf
        @method('PUT')

        <h3 class="text-lg font-bold mb-4">Edit Lokasi</h3>

        <div class="form-control w-full mb-4">
            <label class="label mb-1">
                <span class="label-text">Nama Lokasi <span class="text-red-500">*</span></span>
            </label>
            <input type="text" placeholder="Nama lokasi" class="input input-bordered w-full" id="edit_nama" name="nama" required />
        </div>

        <div class="form-control w-full mb-4">
            <label class="label mb-1">
                <span class="label-text">Alamat</span>
            </label>
            <input type="text" placeholder="Alamat" class="input input-bordered w-full" id="edit_alamat" name="alamat" />
        </div>

        <div class="form-control w-full mb-4">
            <label class="label mb-1">
                <span class="label-text">Kota</span>
            </label>
            <input type="text" placeholder="Kota" class="input input-bordered w-full" id="edit_kota" name="kota" />
        </div>

        <div class="modal-action">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <button class="btn" type="button" onclick="edit_modal.close()">Batal</button>
        </div>
    </form>
</dialog>

{{-- Delete Lokasi Modal --}}
<dialog id="delete_modal" class="modal">
    <form method="POST" class="modal-box" id="delete_form">
        @csrf
        @method('DELETE')

        <h3 class="text-lg font-bold mb-4">Hapus Lokasi</h3>
        <p>Apakah Anda yakin ingin menghapus lokasi <strong id="delete_nama_text"></strong>?</p>
        <p class="text-sm text-gray-500 mt-2">Lokasi yang masih digunakan oleh event tidak dapat dihapus.</p>

        <div class="modal-action">
            <button class="btn bg-red-500 text-white" type="submit">Hapus</button>
            <button class="btn" type="button" onclick="delete_modal.close()">Batal</button>
        </div>
    </form>
</dialog>

<script>
    function openEditModal(button) {
        const id     = button.dataset.id;
        const nama   = button.dataset.nama;
        const alamat = button.dataset.alamat || '';
        const kota   = button.dataset.kota || '';

        document.getElementById('edit_nama').value   = nama;
        document.getElementById('edit_alamat').value = alamat;
        document.getElementById('edit_kota').value   = kota;
        document.getElementById('edit_form').action  = `{{ url('/admin/lokasi') }}/${id}`;

        edit_modal.showModal();
    }

    function openDeleteModal(button) {
        const id   = button.dataset.id;
        const nama = button.dataset.nama;

        document.getElementById('delete_nama_text').textContent = `"${nama}"`;
        document.getElementById('delete_form').action = `{{ url('/admin/lokasi') }}/${id}`;

        delete_modal.showModal();
    }
</script>
@endsection
