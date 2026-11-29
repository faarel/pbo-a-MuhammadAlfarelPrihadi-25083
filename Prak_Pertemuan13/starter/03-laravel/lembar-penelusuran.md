# Lembar Penelusuran — Laravel 13

Nama / NIM: Muhammad Alfarel Prihadi / 4525210083
Proyek yang ditelusuri: `studi-kasus/perpustakaan/03-laravel/`

Isi kolom **Berkas** dan **Baris** dengan yang benar-benar Anda temukan di
proyek ini. Jangan menyalin dari modul — nomor barisnya akan diperiksa.

Kolom **Catatan Anda** diisi satu kalimat dengan bahasa Anda sendiri.

| Konsep OOP (pertemuan) | Wujudnya di Laravel | Berkas | Baris | Catatan Anda |
|---|---|---|---|---|
| Namespace & autoload (9) | PSR-4 `App\` → `app/` | `composer.json`<br>`app/Models/Buku.php` | 25<br>3 | Composer memetakan namespace `App\` ke folder `app/`, sehingga `namespace App\Models;` di Buku.php otomatis ditemukan tanpa `require` manual. |
| Pewarisan (4) | `class Buku extends Model` | `app/Models/Buku.php` | 11 | `Buku` mewarisi `Illuminate\Database\Eloquent\Model` sehingga langsung punya kemampuan simpan, ubah, hapus, dan query tanpa saya tulis. |
| Enkapsulasi (2) | `$fillable` / `$hidden` | `app/Models/Buku.php` | 17–25<br>27 | `$fillable` membatasi kolom yang boleh diisi massal dan `$hidden` menyembunyikan `deleted_at` dari serialisasi, sehingga data internal terlindungi. |
| Polimorfisme (5) | method yang Anda override, dipanggil framework | `app/Models/Buku.php`<br>`app/Exceptions/PerpustakaanException.php`<br>`app/Providers/AppServiceProvider.php` | 33<br>22<br>14 | `casts()`, `render()`, dan `register()` adalah method yang saya override, tetapi yang memanggilnya adalah Laravel, bukan kode saya. |
| Trait (6) | `use HasFactory, SoftDeletes` | `app/Models/Buku.php` | 13 | Trait `SoftDeletes` menambahkan perilaku hapus-lunak (kolom `deleted_at`) ke `Buku` tanpa pewarisan tambahan. |
| Enum (6) | `enum StatusBuku: string` | `app/Enums/StatusBuku.php`<br>`app/Models/Buku.php` | 5<br>36 | Backed enum membatasi status buku hanya `tersedia` atau `dipinjam`, dan di-cast otomatis oleh model dari string di database. |
| Relasi objek (7) | `hasMany()` / `belongsTo()` | `app/Models/Buku.php`<br>`app/Models/Peminjaman.php`<br>`app/Models/Peminjaman.php` | 42<br>30<br>35 | Satu `Buku` punya banyak `Peminjaman` (`hasMany`), dan tiap `Peminjaman` milik satu `Buku` dan satu `Anggota` (`belongsTo`). |
| Abstraksi & interface (6) | interface repository | `app/Repositories/Contracts/BukuRepositoryInterface.php` | 8 | `BukuRepositoryInterface` adalah kontrak yang hanya mendeklarasikan method akses data tanpa isi, sehingga Service tidak terikat ke Eloquent. |
| Exception (10) | custom exception + `render()` | `app/Exceptions/PerpustakaanException.php`<br>`app/Exceptions/BukuTidakDitemukanException.php`<br>`app/Exceptions/BukuTidakBolehDipinjamException.php` | 9, render: 22<br>5<br>5 | Exception turunan `PerpustakaanException` membawa data penyebab, dan `render()` mengubahnya menjadi JSON dengan status HTTP yang tepat. |
| Collections (11) | `Illuminate\Support\Collection` | `app/Repositories/Eloquent/EloquentBukuRepository.php`<br>`app/Repositories/Contracts/BukuRepositoryInterface.php` | 7, 12<br>10 | Repository mengembalikan `Collection` (bukan array mentah) sehingga hasil query bisa langsung dirantai dan diubah jadi resource. |
| Repository & SOLID (12) | Repository + Service | `app/Repositories/Eloquent/EloquentBukuRepository.php`<br>`app/Services/BukuService.php`<br>`app/Services/PeminjamanService.php` | 10<br>10<br>14 | Repository mengurus akses data sedangkan Service mengurus aturan bisnis, sehingga tiap kelas hanya punya satu tanggung jawab. |
| Dependency Injection (13) | constructor injection di Controller | `app/Http/Controllers/Api/BukuController.php`<br>`app/Http/Controllers/Api/PeminjamanController.php`<br>`app/Services/BukuService.php` | 16<br>14<br>12 | Controller menerima Service lewat parameter constructor, dan tidak ada satu pun `new` yang saya tulis untuk membuatnya. |
| Binding interface → implementasi (13) | Service Provider | `app/Providers/AppServiceProvider.php` | 16 | Satu baris `bind()` memberi tahu container bahwa setiap permintaan `BukuRepositoryInterface` dipenuhi oleh `EloquentBukuRepository`. |

> Nomor baris dihitung dari berkas hasil akhir, dengan baris pertama (`<?php`) = baris 1.
> Setelah berkas Anda sunting, cek ulang di VS Code (`Ctrl+G`) sebelum demo.

---

## Pertanyaan lanjutan

**1. Apa yang diwarisi `Buku` dari `Model`?** Sebutkan minimal empat method
yang tersedia tanpa Anda tulis sendiri.

Jawaban: `Buku` mewarisi seluruh perilaku ORM dari `Illuminate\Database\Eloquent\Model`
(`app/Models/Buku.php` baris 11). Method yang tersedia tanpa saya tulis antara lain
`save()`, `update()`, `delete()`, `fill()`, `refresh()`, `toArray()`, serta method statis
`find()`, `create()`, `where()`, dan `query()`. Model juga mewarisi pembuat relasi seperti
`hasMany()` dan `belongsTo()` yang saya pakai di baris 42.

**2. Apa yang terjadi bila `$fillable` dikosongkan?** Coba, lalu tuliskan.

Jawaban: Bila `$fillable` dikosongkan (`app/Models/Buku.php` baris 17–25), Eloquent menganggap tidak ada
kolom yang boleh diisi massal, sehingga `Buku::create($data)` membuang semua nilai kiriman.
Insert yang tersisa gagal di database karena kolom wajib seperti `isbn` tidak punya nilai
(error `SQLSTATE[HY000]: General error: 1364 Field 'isbn' doesn't have a default value`,
respons 500). Bila hanya `bahasa` yang dihapus, POST tetap berhasil, tetapi nilai `bahasa`
diabaikan dan kolom terisi nilai bawaan `'id'` dari migration.

**3. Di mana objek `PeminjamanService` dibuat?** Cari — mungkin tidak ada di
mana pun yang Anda tulis. Jelaskan siapa yang membuatnya.

Jawaban: Tidak ada `new PeminjamanService` di kode saya. Objeknya dibuat oleh Service Container
Laravel. Saat route `POST /api/peminjaman` cocok, container membuat `PeminjamanController`
(`app/Http/Controllers/Api/PeminjamanController.php` baris 14), membaca type hint constructor lewat refleksi, lalu membuat
`PeminjamanService` secara rekursif. Service itu sendiri butuh `BukuRepositoryInterface`
(`app/Services/PeminjamanService.php` baris 20), yang dijawab oleh binding di `app/Providers/AppServiceProvider.php` baris 16.

**4. Bandingkan dengan kode Anda sendiri di sesi 12.** Sebutkan satu hal yang
bentuknya SAMA PERSIS.

Jawaban: Constructor injection pada Service. `PeminjamanService` (`app/Services/PeminjamanService.php` baris 20)
menerima repository bertipe interface lewat constructor dan menyimpannya sebagai properti
`private readonly`, persis seperti `LibraryService` pada refactoring sesi 12 yang menerima
repository-nya dari luar. Keduanya tidak memanggil `new` untuk dependensinya. Bedanya, di sesi 12
saya merakit objek sendiri di `App`, sedangkan di Laravel perakitan itu dikerjakan Service Container
dan Service Provider.

---

## Yang dicatat untuk Tugas 5

| Pertanyaan | Jawaban Anda |
|---|---|
| Berapa berkas yang Anda sentuh? | 10 berkas untuk fitur bahasa: 1 migration baru, `Buku.php`, `StoreBukuRequest.php`, `UpdateBukuRequest.php`, `BukuResource.php`, `BukuController.php`, `BukuService.php`, `BukuRepositoryInterface.php`, `EloquentBukuRepository.php`, dan `BukuSeeder.php`. |
| Berapa lama waktu yang dibutuhkan? | 120 menit |
| Bagian mana yang paling membingungkan? | Menelusuri siapa yang membuat Controller dan Service, karena tidak ada `new` di mana pun, dan memahami bahwa filter `?bahasa=` berjalan sebagai `WHERE` lewat `scopeBerbahasa()` (baris 45 di `app/Models/Buku.php`). |
| Adakah yang "ajaib" — bekerja tanpa Anda tahu sebabnya? | Ya: pemanggilan `render()` pada exception tanpa saya tulis pemanggilannya, dan constructor injection yang terisi otomatis oleh Service Container. |
