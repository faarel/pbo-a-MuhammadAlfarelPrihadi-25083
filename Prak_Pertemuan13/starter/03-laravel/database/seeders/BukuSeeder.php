<?php

namespace Database\Seeders;

use App\Enums\StatusBuku;
use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $daftarBuku = [
            ['isbn' => '978-979-3062-79-2', 'judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'tahun' => 2005, 'jumlah_eksemplar' => 4, 'bahasa' => 'id'],
            ['isbn' => '978-979-97312-3-2', 'judul' => 'Bumi Manusia', 'penulis' => 'Pramoedya Ananta Toer', 'tahun' => 2005, 'jumlah_eksemplar' => 3, 'bahasa' => 'id'],
            ['isbn' => '978-0-13-235088-4', 'judul' => 'Clean Code', 'penulis' => 'Robert C. Martin', 'tahun' => 2008, 'jumlah_eksemplar' => 2, 'bahasa' => 'en'],
            ['isbn' => '978-0-13-468599-1', 'judul' => 'Effective Java', 'penulis' => 'Joshua Bloch', 'tahun' => 2018, 'jumlah_eksemplar' => 2, 'bahasa' => 'en'],
            ['isbn' => '978-9953-36-001-2', 'judul' => 'Al-Muqaddimah', 'penulis' => 'Ibnu Khaldun', 'tahun' => 2004, 'jumlah_eksemplar' => 1, 'bahasa' => 'ar'],
            ['isbn' => '978-602-03-4567-8', 'judul' => 'Pemrograman Berorientasi Objek dengan PHP', 'penulis' => 'Adi Wahyu Pribadi', 'tahun' => 2026, 'jumlah_eksemplar' => 5, 'bahasa' => 'id'],
        ];

        foreach ($daftarBuku as $data) {
            Buku::updateOrCreate(
                ['isbn' => $data['isbn']],
                $data + ['status' => StatusBuku::Tersedia],
            );
        }
    }
}
