<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BukuResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'isbn' => $this->isbn,
            'judul' => $this->judul,
            'penulis' => $this->penulis,
            'tahun' => $this->tahun,
            'jumlah_eksemplar' => $this->jumlah_eksemplar,
            'status' => $this->status->value,
            'bahasa' => $this->bahasa,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
