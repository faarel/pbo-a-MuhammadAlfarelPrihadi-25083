<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PeminjamanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'tanggal_pinjam' => $this->tanggal_pinjam,
            'tanggal_kembali' => $this->tanggal_kembali,
            'buku' => new BukuResource($this->whenLoaded('buku')),
            'anggota' => [
                'id' => $this->anggota?->id,
                'kode_anggota' => $this->anggota?->kode_anggota,
                'nama' => $this->anggota?->nama,
            ],
        ];
    }
}
