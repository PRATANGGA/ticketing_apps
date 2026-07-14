<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Only admin users are allowed.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role === 'admin';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'judul'          => 'required|string|max:255',
            'deskripsi'      => 'required|string',
            'lokasi'         => 'required|string|max:255',
            'kategori_id'    => 'required|exists:kategoris,id',
            'tanggal_waktu'  => 'required|date|after:now',
            'gambar'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            // Ticket validation
            'tikets'         => 'required|array|min:1',
            'tikets.*.tipe'  => 'required|in:reguler,premium',
            'tikets.*.harga' => 'required|numeric|min:0',
            'tikets.*.stok'  => 'required|integer|min:0',
            'tikets.*.id'    => 'nullable|exists:tikets,id',
        ];

        // On update, relax tanggal_waktu rule if the event has sales
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $event = $this->route('event');
            if ($event && $event->hasSales()) {
                $rules['tanggal_waktu'] = 'required|date';
            }
        }

        return $rules;
    }

    /**
     * Get custom error messages in Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'judul.required'          => 'Judul event wajib diisi.',
            'judul.string'            => 'Judul event harus berupa teks.',
            'judul.max'               => 'Judul event maksimal 255 karakter.',

            'deskripsi.required'      => 'Deskripsi event wajib diisi.',
            'deskripsi.string'        => 'Deskripsi event harus berupa teks.',

            'lokasi.required'         => 'Lokasi event wajib diisi.',
            'lokasi.string'           => 'Lokasi event harus berupa teks.',
            'lokasi.max'              => 'Lokasi event maksimal 255 karakter.',

            'kategori_id.required'    => 'Kategori event wajib dipilih.',
            'kategori_id.exists'      => 'Kategori yang dipilih tidak valid.',

            'tanggal_waktu.required'  => 'Tanggal dan waktu event wajib diisi.',
            'tanggal_waktu.date'      => 'Format tanggal dan waktu tidak valid.',
            'tanggal_waktu.after'     => 'Tanggal dan waktu event harus setelah waktu sekarang.',

            'gambar.image'            => 'File harus berupa gambar.',
            'gambar.mimes'            => 'Gambar harus berformat JPG, JPEG, atau PNG.',
            'gambar.max'              => 'Ukuran gambar maksimal 2MB.',

            'tikets.required'         => 'Minimal harus ada 1 tiket.',
            'tikets.array'            => 'Data tiket tidak valid.',
            'tikets.min'              => 'Minimal harus ada 1 tiket.',

            'tikets.*.tipe.required'  => 'Tipe tiket wajib dipilih.',
            'tikets.*.tipe.in'        => 'Tipe tiket harus reguler atau premium.',
            'tikets.*.harga.required' => 'Harga tiket wajib diisi.',
            'tikets.*.harga.numeric'  => 'Harga tiket harus berupa angka.',
            'tikets.*.harga.min'      => 'Harga tiket tidak boleh negatif.',
            'tikets.*.stok.required'  => 'Stok tiket wajib diisi.',
            'tikets.*.stok.integer'   => 'Stok tiket harus berupa bilangan bulat.',
            'tikets.*.stok.min'       => 'Stok tiket tidak boleh negatif.',
            'tikets.*.id.exists'      => 'Data tiket tidak ditemukan.',
        ];
    }
}
