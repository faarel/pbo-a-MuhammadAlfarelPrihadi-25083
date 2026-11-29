<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePeminjamanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'buku_id' => ['required', 'integer'],
            'anggota_id' => ['required', 'integer', 'exists:anggota,id'],
            'tanggal_pinjam' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'buku_id.required' => 'ID buku wajib diisi.',
            'buku_id.integer' => 'ID buku harus berupa angka.',
            'anggota_id.required' => 'ID anggota wajib diisi.',
            'anggota_id.integer' => 'ID anggota harus berupa angka.',
            'anggota_id.exists' => 'Anggota tidak ditemukan.',
            'tanggal_pinjam.date' => 'Tanggal pinjam harus berupa tanggal yang valid (YYYY-MM-DD).',
        ];
    }
}
