<?php
declare(strict_types=1);

namespace Perpustakaan\Repository;

use Countable;
use Perpustakaan\Model\Buku;

/**
 * Koleksi buku di memori, dikunci dengan ISBN (nomor induk).
 * Setara Repository<Buku> pada versi Java.
 */
final class KoleksiBuku implements Countable
{
    /** @var array<string,Buku> */
    private array $data = [];

    /** Menyimpan buku; ISBN yang sama menimpa data lama. */
    public function simpan(Buku $buku): void
    {
        $this->data[$buku->getNomorInduk()] = $buku;
    }

    public function cariByIsbn(string $isbn): ?Buku
    {
        return $this->data[$isbn] ?? null;
    }

    public function hapus(string $isbn): bool
    {
        if (!array_key_exists($isbn, $this->data)) {
            return false;
        }
        unset($this->data[$isbn]);
        return true;
    }

    /** @return Buku[] salinan array (daftar berindeks 0..n-1) */
    public function semua(): array
    {
        return array_values($this->data);
    }

    public function count(): int
    {
        return count($this->data);
    }

    /** @param callable(Buku):bool $predikat */
    public function filter(callable $predikat): self
    {
        $hasil = new self();
        foreach ($this->data as $buku) {
            if ($predikat($buku)) {
                $hasil->simpan($buku);
            }
        }
        return $hasil;
    }

    /**
     * @template R
     * @param callable(Buku):R $transform
     * @return R[]
     */
    public function map(callable $transform): array
    {
        return array_map($transform, array_values($this->data));
    }

    /** @param callable(Buku):int|float $pengambilNilai */
    public function jumlahkan(callable $pengambilNilai): float
    {
        $total = 0.0;
        foreach ($this->data as $buku) {
            $total += $pengambilNilai($buku);
        }
        return $total;
    }

    /**
     * @param callable(Buku):string $pengambilKunci
     * @return array<string,Buku[]>
     */
    public function kelompokkan(callable $pengambilKunci): array
    {
        $hasil = [];
        foreach ($this->data as $buku) {
            $hasil[$pengambilKunci($buku)][] = $buku;
        }
        return $hasil;
    }
}
