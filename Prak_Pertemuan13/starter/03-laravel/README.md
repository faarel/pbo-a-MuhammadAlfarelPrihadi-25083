# Praktikum Sesi 13 — Menelusuri dan Memodifikasi Aplikasi Laravel 13

## 1. Nama - NPM

Muhammad Alfarel Prihadi - 4525210083

## 2. Kelas

A

## 3. Panduan Instalasi

Prasyarat: PHP 8.3 atau lebih baru, Composer, XAMPP (Apache & MySQL), dan ekstensi `pdo_mysql` aktif.

```powershell
# 1. Masuk ke folder proyek Laravel
cd path\ke\03-laravel

# 2. Pasang dependensi
composer install

# 3. Siapkan berkas environment dan kunci aplikasi
copy .env.example .env
php artisan key:generate

# 4. Jalankan Apache dan MySQL dari XAMPP Control Panel.
#    Buka http://localhost/phpmyadmin dan buat database perpustakaan_laravel.
#    Atur koneksi MySQL di .env:
#    DB_CONNECTION=mysql
#    DB_HOST=127.0.0.1
#    DB_PORT=3306
#    DB_DATABASE=perpustakaan_laravel
#    DB_USERNAME=root
#    DB_PASSWORD=

# 5. Jalankan migrasi dan seeder (6 buku, 2 anggota)
php artisan migrate --seed
```

Bila perubahan kode tidak terasa, jalankan `php artisan optimize:clear`.

Berkas yang ditambahkan atau diganti pada praktikum ini:

| Folder | Isi |
|---|---|
| `database/migrations/` | `buku`, `anggota`, `peminjaman`, dan penambahan kolom `bahasa` |
| `database/seeders/` | `DatabaseSeeder`, `BukuSeeder` |
| `app/Enums`, `app/Models` | `StatusBuku`, `Buku`, `Anggota`, `Peminjaman` |
| `app/Exceptions` | `PerpustakaanException`, `BukuTidakDitemukanException`, `BukuTidakBolehDipinjamException` |
| `app/Repositories`, `app/Services` | Interface, implementasi Eloquent, `BukuService`, `PeminjamanService` |
| `app/Providers` | `AppServiceProvider` (binding interface ke implementasi) |
| `app/Http` | Form Request, API Resource, dan Controller `Api/` |
| `routes/api.php` | Seluruh route API |

## 4. Panduan Running Laravel

```powershell
php artisan serve
```

Server berjalan di `http://localhost:8000`. Seluruh endpoint berawalan `/api`.
Buka `http://localhost:8000/api/buku` di browser; daftar buku tampil dalam JSON.

Perintah bantu:

```powershell
php artisan migrate:status          # memastikan 4 migration buku/anggota/peminjaman/bahasa berstatus Ran
php artisan route:list --path=api   # daftar route API
Get-Content storage\logs\laravel.log -Tail 5   # melihat SQL hasil filter ?bahasa=
```

## 5. SS Route (`api.php`)

![Screenshot Route api.php](screenshots/image.png)

Ringkasan route:

| Method | URI | Controller@method |
|---|---|---|
| GET | `/api/buku` | `BukuController@index` |
| POST | `/api/buku` | `BukuController@store` |
| GET | `/api/buku/{id}` | `BukuController@show` |
| PUT | `/api/buku/{id}` | `BukuController@update` |
| DELETE | `/api/buku/{id}` | `BukuController@destroy` |
| GET | `/api/peminjaman` | `PeminjamanController@index` |
| POST | `/api/peminjaman` | `PeminjamanController@store` |
| PUT | `/api/peminjaman/{id}/kembalikan` | `PeminjamanController@kembalikan` |

## 6. Percobaan Hasil API per Route

Semua perintah dijalankan di PowerShell dengan `curl.exe` (bukan alias `curl`), saat `php artisan serve` aktif.
Tanda `\"` di dalam tanda kutip tunggal diperlukan agar JSON terkirim utuh oleh `curl.exe` di Windows.
Bila JSON tetap rusak, simpan isinya ke `body.json` lalu kirim dengan `-d "@body.json"`.

### 6.1 `GET /api/buku` — daftar buku

```powershell
curl.exe -s http://localhost:8000/api/buku -H "Accept: application/json"
```

![GET /api/buku](screenshots/image-1.png)

**Filter bahasa** (`scopeBerbahasa`, dijalankan sebagai klausa `WHERE`):

```powershell
curl.exe -s "http://localhost:8000/api/buku?bahasa=id" -H "Accept: application/json"
curl.exe -s "http://localhost:8000/api/buku?bahasa=en" -H "Accept: application/json"
curl.exe -s "http://localhost:8000/api/buku?bahasa=ar" -H "Accept: application/json"
```

![GET /api/buku?bahasa=id](screenshots/image-2.png)
Bukti SQL di log (harus memuat `where "bahasa" = ?`):

```powershell
Get-Content storage\logs\laravel.log -Tail 5
```

![Log SQL filter bahasa](screenshots/image-3.png)

### 6.2 `POST /api/buku` — tambah buku

Berhasil (HTTP 201, `bahasa` muncul di respons):

```powershell
curl.exe -s -i -X POST http://localhost:8000/api/buku -H "Content-Type: application/json" -H "Accept: application/json" -d '{\"isbn\":\"978-602-1234-56-7\",\"judul\":\"Uji\",\"penulis\":\"X\",\"tahun\":2026,\"jumlah_eksemplar\":2,\"bahasa\":\"id\"}'
```

![POST /api/buku berhasil](screenshots/image-4.png)

Ditolak tanpa `bahasa` (HTTP 422, pesan berbahasa Indonesia):

```powershell
curl.exe -s -i -X POST http://localhost:8000/api/buku -H "Content-Type: application/json" -H "Accept: application/json" -d '{\"isbn\":\"978-602-1234-56-8\",\"judul\":\"Uji\",\"penulis\":\"X\",\"tahun\":2026,\"jumlah_eksemplar\":2}'
```

![POST /api/buku tanpa bahasa](screenshots/image-5.png)

Ditolak dengan `bahasa` di luar daftar (`"bahasa":"fr"`, HTTP 422):

```powershell
curl.exe -s -i -X POST http://localhost:8000/api/buku -H "Content-Type: application/json" -H "Accept: application/json" -d '{\"isbn\":\"978-602-1234-56-9\",\"judul\":\"Uji\",\"penulis\":\"X\",\"tahun\":2026,\"jumlah_eksemplar\":2,\"bahasa\":\"fr\"}'
```

![POST /api/buku bahasa tidak valid](screenshots/image-6.png)

### 6.3 `GET /api/buku/{id}` — detail buku

```powershell
curl.exe -s http://localhost:8000/api/buku/1 -H "Accept: application/json"
```

![GET /api/buku/1](screenshots/image-7.png)

Id yang tidak ada (HTTP 404 dari `BukuTidakDitemukanException::render()`):

```powershell
curl.exe -s -i http://localhost:8000/api/buku/999 -H "Accept: application/json"
```

![GET /api/buku/999](screenshots/image-8.png)

### 6.4 `PUT /api/buku/{id}` — ubah buku

```powershell
curl.exe -s -X PUT http://localhost:8000/api/buku/1 -H "Content-Type: application/json" -H "Accept: application/json" -d '{\"isbn\":\"978-979-3062-79-2\",\"judul\":\"Laskar Pelangi (Edisi Baru)\",\"penulis\":\"Andrea Hirata\",\"tahun\":2005,\"jumlah_eksemplar\":5,\"bahasa\":\"id\"}'
```

![PUT /api/buku/1](screenshots/image-9.png)

### 6.5 `DELETE /api/buku/{id}` — hapus buku (soft delete)

Hapus buku hasil percobaan POST (ganti `7` dengan id buku baru Anda; lihat `id` pada respons 6.2):

```powershell
curl.exe -s -X DELETE http://localhost:8000/api/buku/7 -H "Accept: application/json"
```

![DELETE /api/buku/7](screenshots/image-10.png)

Verifikasi: buku tidak lagi muncul pada `GET /api/buku` (baris tetap ada di database dengan `deleted_at` terisi).

### 6.6 `GET /api/peminjaman` — daftar peminjaman

```powershell
curl.exe -s http://localhost:8000/api/peminjaman -H "Accept: application/json"
```

![GET /api/peminjaman](screenshots/image-11.png)
### 6.7 `POST /api/peminjaman` — pinjam buku

Berhasil (HTTP 201, status buku menjadi `dipinjam`):

```powershell
curl.exe -s -i -X POST http://localhost:8000/api/peminjaman -H "Content-Type: application/json" -H "Accept: application/json" -d '{\"buku_id\":1,\"anggota_id\":1}'
```

![POST /api/peminjaman berhasil](screenshots/image-12.png)

Mengulang perintah yang sama ditolak (HTTP 422 dari `BukuTidakBolehDipinjamException`, berisi `isbn` dan `alasan`):

![POST /api/peminjaman ditolak 422](screenshots/image-13.png)

### 6.8 `PUT /api/peminjaman/{id}/kembalikan` — kembalikan buku

```powershell
curl.exe -s -X PUT http://localhost:8000/api/peminjaman/1/kembalikan -H "Accept: application/json"
```

![PUT /api/peminjaman/1/kembalikan](screenshots/image-14.png)

Setelah pengembalian, `GET /api/buku/1` kembali menampilkan `"status": "tersedia"`.
