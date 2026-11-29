<?php

namespace App\Repositories\Contracts;

use App\Models\Buku;
use Illuminate\Support\Collection;

interface BukuRepositoryInterface
{
    public function semua(?string $bahasa = null): Collection;

    public function cariById(int $id): ?Buku;

    public function simpan(array $data): Buku;

    public function perbarui(Buku $buku, array $data): Buku;

    public function hapus(Buku $buku): void;
}
