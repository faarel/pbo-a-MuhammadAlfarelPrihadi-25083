<?php

namespace App\Services;

use App\Enums\StatusBuku;
use App\Exceptions\BukuTidakBolehDipinjamException;
use App\Exceptions\BukuTidakDitemukanException;
use App\Exceptions\PerpustakaanException;
use App\Models\Peminjaman;
use App\Repositories\Contracts\BukuRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PeminjamanService
{
    private const STATUS_DIPINJAM = 'dipinjam';

    private const STATUS_DIKEMBALIKAN = 'dikembalikan';

    public function __construct(
        private readonly BukuRepositoryInterface $bukuRepository,
    ) {}

    public function daftar(): Collection
    {
        // Eager loading: menghindari masalah N+1 saat menampilkan buku dan anggota.
        return Peminjaman::with(['buku', 'anggota'])->orderByDesc('id')->get();
    }

    public function pinjam(array $data): Peminjaman
    {
        $buku = $this->bukuRepository->cariById($data['buku_id'])
            ?? throw new BukuTidakDitemukanException($data['buku_id']);

        if ($buku->status !== StatusBuku::Tersedia) {
            throw new BukuTidakBolehDipinjamException(
                $buku->isbn,
                "status buku saat ini '{$buku->status->value}'",
            );
        }

        return DB::transaction(function () use ($buku, $data) {
            $peminjaman = Peminjaman::create([
                'buku_id' => $buku->id,
                'anggota_id' => $data['anggota_id'],
                'tanggal_pinjam' => $data['tanggal_pinjam'] ?? now()->toDateString(),
                'status' => self::STATUS_DIPINJAM,
            ]);

            $this->bukuRepository->perbarui($buku, ['status' => StatusBuku::Dipinjam]);

            return $peminjaman->load(['buku', 'anggota']);
        });
    }

    public function kembalikan(int $id): Peminjaman
    {
        $peminjaman = Peminjaman::with('buku')->find($id)
            ?? throw new PerpustakaanException('Data peminjaman tidak ditemukan.', 404, ['id' => $id]);

        if ($peminjaman->status === self::STATUS_DIKEMBALIKAN) {
            throw new PerpustakaanException('Buku ini sudah dikembalikan.', 422, ['id' => $id]);
        }

        DB::transaction(function () use ($peminjaman) {
            $peminjaman->update([
                'status' => self::STATUS_DIKEMBALIKAN,
                'tanggal_kembali' => now()->toDateString(),
            ]);

            $this->bukuRepository->perbarui($peminjaman->buku, ['status' => StatusBuku::Tersedia]);
        });

        return $peminjaman->load(['buku', 'anggota']);
    }
}
