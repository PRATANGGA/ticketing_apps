@extends('layouts.admin_layouts')

@section('title', 'Tambah Event')

@section('content')
<div class="container mx-auto max-w-4xl">
    {{-- Back Button --}}
    <div class="mb-6">
        <a href="{{ route('admin.events.index') }}" class="btn btn-ghost btn-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h2 class="text-2xl font-bold mb-6">Tambah Event Baru</h2>

        {{-- Validation Errors --}}
        @if($errors->any())
            <div class="alert alert-error mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="font-semibold">Terdapat kesalahan:</p>
                    <ul class="list-disc list-inside mt-1 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Event Fields --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                {{-- Judul --}}
                <div class="space-y-2">
                    <label class="block">
                        <span class="text-sm font-medium text-gray-700">Judul Event</span>
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="judul" value="{{ old('judul') }}" placeholder="Masukkan judul event"
                           class="input input-bordered w-full @error('judul') input-error @enderror" required />
                    @error('judul')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kategori --}}
                <div class="space-y-2">
                    <label class="block">
                        <span class="text-sm font-medium text-gray-700">Kategori</span>
                        <span class="text-red-500">*</span>
                    </label>
                    <select name="kategori_id" class="select select-bordered w-full @error('kategori_id') select-error @enderror" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Lokasi --}}
                <div class="space-y-2">
                    <label class="block">
                        <span class="text-sm font-medium text-gray-700">Lokasi</span>
                        <span class="text-red-500">*</span>
                    </label>
                    <select name="lokasi_id" class="select select-bordered w-full @error('lokasi_id') select-error @enderror" required>
                        <option value="">Pilih Lokasi</option>
                        @foreach($lokasis as $lokasi)
                            <option value="{{ $lokasi->id }}" {{ old('lokasi_id') == $lokasi->id ? 'selected' : '' }}>
                                {{ $lokasi->nama }}{{ $lokasi->kota ? ' — ' . $lokasi->kota : '' }}
                            </option>
                        @endforeach
                    </select>
                    @if($lokasis->isEmpty())
                        <p class="text-amber-600 text-xs mt-1">
                            Belum ada lokasi. <a href="{{ route('admin.lokasi.index') }}" class="underline font-medium">Tambah lokasi terlebih dahulu.</a>
                        </p>
                    @endif
                    @error('lokasi_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tanggal & Waktu --}}
                <div class="space-y-2">
                    <label class="block">
                        <span class="text-sm font-medium text-gray-700">Tanggal & Waktu</span>
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" name="tanggal_waktu" value="{{ old('tanggal_waktu') }}"
                           class="input input-bordered w-full @error('tanggal_waktu') input-error @enderror" required />
                    @error('tanggal_waktu')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Gambar --}}
                <div class="space-y-2">
                    <label class="block">
                        <span class="text-sm font-medium text-gray-700">Gambar Event</span>
                    </label>
                    <input type="file" name="gambar" accept="image/jpeg,image/jpg,image/png" id="gambarInput"
                           class="file-input file-input-bordered w-full @error('gambar') file-input-error @enderror" />
                    <p class="text-xs text-gray-500">Format: JPG, JPEG, PNG. Maksimal 2MB.</p>
                    @error('gambar')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Image Preview --}}
                <div class="space-y-2">
                    <label class="block">
                        <span class="text-sm font-medium text-gray-700">Preview Gambar</span>
                    </label>
                    <div id="imagePreviewContainer" class="hidden">
                        <img id="imagePreview" src="" alt="Preview" class="w-full h-40 object-cover rounded-lg border" />
                    </div>
                    <div id="imagePlaceholder" class="w-full h-40 rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center text-gray-400">
                        <span class="text-sm">Preview gambar akan muncul di sini</span>
                    </div>
                </div>
            </div>

            {{-- Deskripsi --}}
            <div class="space-y-2 mb-8">
                <label class="block">
                    <span class="text-sm font-medium text-gray-700">Deskripsi</span>
                    <span class="text-red-500">*</span>
                </label>
                <textarea name="deskripsi" rows="4" placeholder="Masukkan deskripsi event"
                          class="textarea textarea-bordered w-full @error('deskripsi') textarea-error @enderror" required>{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tickets Section --}}
            <div class="border-t pt-6 mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">
                        Tiket
                        <span class="text-red-500">*</span>
                    </h3>
                    <button type="button" onclick="addTicket()" class="btn btn-outline btn-sm btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Tiket
                    </button>
                </div>

                @error('tikets')
                    <p class="text-red-500 text-xs mb-3">{{ $message }}</p>
                @enderror

                <div id="ticketContainer" class="space-y-4">
                    {{-- Ticket cards will be rendered by JavaScript --}}
                </div>
            </div>

            {{-- Submit Button --}}
            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.events.index') }}" class="btn btn-ghost">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Event
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let ticketCount = 0;

    function addTicket(data = null) {
        ticketCount++;
        const container = document.getElementById('ticketContainer');
        const index = container.children.length;

        const tipe = data ? data.tipe : 'reguler';
        const harga = data ? data.harga : '';
        const stok = data ? data.stok : '';

        const card = document.createElement('div');
        card.className = 'bg-gray-50 rounded-lg p-4 border';
        card.id = `ticket-card-${ticketCount}`;

        card.innerHTML = `
            <div class="flex justify-between items-center mb-3">
                <h4 class="font-medium text-gray-700">Tiket #${ticketCount}</h4>
                <button type="button" onclick="removeTicket(this)" class="btn btn-ghost btn-xs text-red-500 hover:text-red-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Hapus
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">Tipe Tiket</label>
                    <select name="tikets[${index}][tipe]" class="select select-bordered w-full select-sm" required>
                        <option value="reguler" ${tipe === 'reguler' ? 'selected' : ''}>Reguler</option>
                        <option value="premium" ${tipe === 'premium' ? 'selected' : ''}>Premium</option>
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">Harga (Rp)</label>
                    <input type="number" name="tikets[${index}][harga]" value="${harga}" min="0" step="1000" placeholder="0"
                           class="input input-bordered w-full input-sm" required />
                </div>
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">Stok</label>
                    <input type="number" name="tikets[${index}][stok]" value="${stok}" min="0" placeholder="0"
                           class="input input-bordered w-full input-sm" required />
                </div>
            </div>
        `;

        container.appendChild(card);
    }

    function removeTicket(button) {
        const container = document.getElementById('ticketContainer');
        if (container.children.length <= 1) {
            alert('Minimal harus ada 1 tiket.');
            return;
        }
        button.closest('.bg-gray-50').remove();
        reindexTickets();
    }

    function reindexTickets() {
        const container = document.getElementById('ticketContainer');
        const cards = container.children;
        for (let i = 0; i < cards.length; i++) {
            const card = cards[i];
            card.querySelector('h4').textContent = `Tiket #${i + 1}`;

            const selects = card.querySelectorAll('select');
            selects.forEach(sel => {
                sel.name = sel.name.replace(/tikets\[\d+\]/, `tikets[${i}]`);
            });

            const inputs = card.querySelectorAll('input');
            inputs.forEach(inp => {
                inp.name = inp.name.replace(/tikets\[\d+\]/, `tikets[${i}]`);
            });
        }
    }

    // Image preview
    document.getElementById('gambarInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const previewContainer = document.getElementById('imagePreviewContainer');
        const placeholder = document.getElementById('imagePlaceholder');
        const preview = document.getElementById('imagePreview');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                previewContainer.classList.remove('hidden');
                placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            previewContainer.classList.add('hidden');
            placeholder.classList.remove('hidden');
        }
    });

    // Add 1 default ticket on page load
    document.addEventListener('DOMContentLoaded', function() {
        addTicket();
    });
</script>
@endsection
