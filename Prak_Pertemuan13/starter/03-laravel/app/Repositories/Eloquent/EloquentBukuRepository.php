<?php

namespace App\Repositories\Eloquent;

use App\Models\Buku;
use App\Repositories\Contracts\BukuRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class EloquentBukuRepository implements BukuRepositoryInterface
{
    public function semua(?string $bahasa = null): Collection
    {
        $query = Buku::query()->orderBy('id');

        if ($bahasa !== null && $bahasa !== '') {
            $query->berbahasa($bahasa);
        }

        // Cek hasilnya di storage/logs/laravel.log: filter berjalan sebagai klausa WHERE.
        Log::info('SQL daftar buku', [
            'sql' => $query->toSql(),
            'bindings' => $query->getBindings(),
        ]);

        return $query->get();
    }

    public function cariById(int $id): ?Buku
    {
        return Buku::find($id);
    }

    public function simpan(array $data): Buku
    {
        return Buku::create($data);
    }

    public function perbarui(Buku $buku, array $data): Buku
    {
        $buku->update($data);

        return $buku;
    }

    public function hapus(Buku $buku): void
    {
        $buku->delete();
    }
}
