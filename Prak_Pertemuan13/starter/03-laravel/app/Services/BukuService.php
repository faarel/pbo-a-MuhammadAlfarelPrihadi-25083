<?php

namespace App\Services;

use App\Exceptions\BukuTidakDitemukanException;
use App\Models\Buku;
use App\Repositories\Contracts\BukuRepositoryInterface;
use Illuminate\Support\Collection;

class BukuService
{
    public function __construct(
        private readonly BukuRepositoryInterface $bukuRepository,
    ) {}

    public function daftar(?string $bahasa = null): Collection
    {
        return $this->bukuRepository->semua($bahasa);
    }

    public function cari(int $id): Buku
    {
        return $this->bukuRepository->cariById($id)
            ?? throw new BukuTidakDitemukanException($id);
    }

    public function simpan(array $data): Buku
    {
        return $this->bukuRepository->simpan($data)->refresh();
    }

    public function perbarui(int $id, array $data): Buku
    {
        return $this->bukuRepository->perbarui($this->cari($id), $data);
    }

    public function hapus(int $id): void
    {
        $this->bukuRepository->hapus($this->cari($id));
    }
}
