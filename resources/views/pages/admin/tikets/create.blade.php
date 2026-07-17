@extends('layouts.admin_layouts')

@section('title', 'Tambah Tiket')

@section('content')
<div class="container mx-auto p-10 max-w-2xl">

    {{-- Breadcrumb / Back --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('tikets.index') }}" class="btn btn-ghost btn-sm gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
        <span class="text-gray-400">/</span>
        <h1 class="text-2xl font-semibold text-gray-800">Tambah Tiket</h1>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">

        {{-- Validation Errors --}}
        @if($errors->any())
            <div class="alert alert-error mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('tikets.store') }}" id="form-tambah-tiket">
            @csrf

            {{-- Event --}}
            <div class="form-control w-full mb-5">
                <label class="label pb-1" for="event_id">
                    <span class="label-text font-medium text-gray-700">
                        Event <span class="text-red-500">*</span>
                    </span>
                </label>
                <select name="event_id" id="event_id"
                        class="select select-bordered w-full @error('event_id') select-error @enderror"
                        required>
                    <option value="">— Pilih Event —</option>
                    @foreach($events as $event)
                        <option value="{{ $event->id }}"
                            {{ old('event_id') == $event->id ? 'selected' : '' }}>
                            {{ $event->judul ?? $event->nama }}
                        </option>
                    @endforeach
                </select>
                @error('event_id')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
                @if($events->isEmpty())
                    <span class="text-amber-500 text-sm mt-1">
                        Belum ada event. <a href="#" class="underline">Tambah event terlebih dahulu</a>.
                    </span>
                @endif
            </div>

            {{-- Tipe --}}
            <div class="form-control w-full mb-5">
                <label class="label pb-2">
                    <span class="label-text font-medium text-gray-700">
                        Tipe Tiket <span class="text-red-500">*</span>
                    </span>
                </label>
                <div class="flex gap-6">
                    <label class="flex items-center gap-3 cursor-pointer px-4 py-3 border rounded-xl
                                  has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50 transition-colors flex-1">
                        <input type="radio" name="tipe" value="reguler"
                               class="radio radio-primary"
                               {{ old('tipe', 'reguler') === 'reguler' ? 'checked' : '' }}>
                        <div>
                            <p class="font-semibold text-gray-800">Reguler</p>
                            <p class="text-xs text-gray-500">Tiket umum / standar</p>
                        </div>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer px-4 py-3 border rounded-xl
                                  has-[:checked]:border-purple-500 has-[:checked]:bg-purple-50 transition-colors flex-1">
                        <input type="radio" name="tipe" value="premium"
                               class="radio radio-secondary"
                               {{ old('tipe') === 'premium' ? 'checked' : '' }}>
                        <div>
                            <p class="font-semibold text-gray-800">Premium</p>
                            <p class="text-xs text-gray-500">Tiket VIP / eksklusif</p>
                        </div>
                    </label>
                </div>
                @error('tipe')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            {{-- Harga --}}
            <div class="form-control w-full mb-5">
                <label class="label pb-1" for="harga">
                    <span class="label-text font-medium text-gray-700">
                        Harga <span class="text-red-500">*</span>
                    </span>
                    <span class="label-text-alt text-gray-400">dalam Rupiah (Rp)</span>
                </label>
                <label class="input input-bordered flex items-center gap-2 @error('harga') input-error @enderror">
                    <span class="text-gray-500 font-medium text-sm">Rp</span>
                    <input type="number" name="harga" id="harga"
                           class="grow"
                           placeholder="Contoh: 150000"
                           value="{{ old('harga') }}"
                           min="0"
                           step="1000"
                           required />
                </label>
                @error('harga')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            {{-- Stok --}}
            <div class="form-control w-full mb-8">
                <label class="label pb-1" for="stok">
                    <span class="label-text font-medium text-gray-700">
                        Stok <span class="text-red-500">*</span>
                    </span>
                    <span class="label-text-alt text-gray-400">jumlah tiket tersedia</span>
                </label>
                <input type="number" name="stok" id="stok"
                       class="input input-bordered w-full @error('stok') input-error @enderror"
                       placeholder="Contoh: 100"
                       value="{{ old('stok') }}"
                       min="0"
                       required />
                @error('stok')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            {{-- Actions --}}
            <div class="flex gap-3">
                <button type="submit" class="btn btn-primary flex-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M17 3H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V7zm-5 16c-1.66 0-3-1.34-3-3s1.34-3 3-3 3 1.34 3 3-1.34 3-3 3zm3-10H5V5h10z"/>
                    </svg>
                    Simpan Tiket
                </button>
                <a href="{{ route('tikets.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
