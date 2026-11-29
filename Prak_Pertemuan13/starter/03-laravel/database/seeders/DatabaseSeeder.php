<?php

namespace Database\Seeders;

use App\Models\Anggota;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(BukuSeeder::class);

        Anggota::updateOrCreate(
            ['kode_anggota' => 'AGT-001'],
            ['nama' => 'Muhammad Alfarel Prihadi', 'tipe_anggota' => 'mahasiswa'],
        );

        Anggota::updateOrCreate(
            ['kode_anggota' => 'AGT-002'],
            ['nama' => 'Siti Rahmawati', 'tipe_anggota' => 'dosen'],
        );
    }
}
