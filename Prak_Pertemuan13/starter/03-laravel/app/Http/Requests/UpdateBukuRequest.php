<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBukuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'isbn' => ['required', 'string', 'max:20', Rule::unique('buku', 'isbn')->ignore($this->route('id'))],
            'judul' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:255'],
            'tahun' => ['required', 'integer', 'min:1000', 'max:'.(date('Y') + 1)],
            'jumlah_eksemplar' => ['required', 'integer', 'min:0'],
            'bahasa' => ['required', 'string', 'in:id,en,ar'],
        ];
    }

    public function messages(): array
    {
        return [
            'isbn.required' => 'ISBN wajib diisi.',
            'isbn.unique' => 'ISBN sudah dipakai buku lain.',
            'judul.required' => 'Judul buku wajib diisi.',
            'penulis.required' => 'Nama penulis wajib diisi.',
            'tahun.required' => 'Tahun terbit wajib diisi.',
            'tahun.integer' => 'Tahun terbit harus berupa angka.',
            'jumlah_eksemplar.required' => 'Jumlah eksemplar wajib diisi.',
            'jumlah_eksemplar.integer' => 'Jumlah eksemplar harus berupa angka.',
            'bahasa.required' => 'Bahasa buku wajib diisi.',
            'bahasa.string' => 'Bahasa buku harus berupa teks.',
            'bahasa.in' => 'Bahasa buku harus salah satu dari: id, en, ar.',
        ];
    }
}
