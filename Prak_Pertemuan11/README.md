# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Muhammad Alfarel Prihadi |
| **NPM** | 4525210183 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | 11 - Collections, Generics, dan Operasi Fungsional |


---

## 1. Tujuan Praktikum

Praktikum ini mengimplementasikan sistem perpustakaan sederhana dalam Java dan PHP. Fokusnya meliputi:

1. Pengelolaan koleksi buku melalui repository.
2. Penggunaan **generics** pada repository Java.
3. Pengolahan koleksi dengan operasi fungsional seperti filter, map, pengelompokan, dan agregasi.
4. Penerapan komposisi buku dan bab, validasi stok, serta exception domain.
5. Pengujian unit dan pembuatan laporan daftar buku.

## 2. Struktur Proyek

```text
Prak11/
├── README.md
├── images/
│   ├── RunJava1.png
│   ├── RunJava2.png
│   ├── RunJava3.png
│   └── RunPhp.png
├── java/
│   ├── pom.xml
│   └── src/
│       ├── main/java/id/ac/univpancasila/perpustakaan/
│       │   ├── Main.java
│       │   ├── exception/
│       │   │   ├── AnggotaTidakDitemukanException.java
│       │   │   ├── BatasPinjamTerlampauiException.java
│       │   │   ├── BukuSedangDipinjamException.java
│       │   │   ├── BukuTidakDitemukanException.java
│       │   │   └── PerpustakaanException.java
│       │   ├── model/Buku.java
│       │   ├── repository/Repository.java
│       │   └── service/
│       │       ├── LibraryService.java
│       │       └── PerpustakaanService.java
│       └── test/java/id/ac/univpancasila/perpustakaan/
│           ├── repository/RepositoryTest.java
│           └── service/LibraryServiceTest.java
└── php/
    ├── composer.json
    ├── composer.lock
    ├── phpunit.xml
    ├── bukti-relasi.md
    ├── .composer-deps/                  # Dependensi Composer
    ├── src/
    │   ├── Repository/KoleksiBuku.php
    │   ├── exception/
    │   │   ├── AnggotaTidakDitemukanException.php
    │   │   ├── BatasPinjamTerlampauiException.php
    │   │   ├── BukuSedangDipinjamException.php
    │   │   ├── BukuTidakDitemukanException.php
    │   │   └── PerpustakaanException.php
    │   ├── model/Buku.php
    │   └── service/
    │       ├── LibraryService.php
    │       └── PerpustakaanService.php
    ├── test/
    │   ├── KoleksiBukuTest.php
    │   └── repository/KoleksiBukuTest.php
    └── vendor/
        ├── composer.json
        ├── composer.lock
        ├── laporan_buku.txt
        └── main.php
```

## 3. Implementasi Java

### 3.1. `Repository.java`

`Repository<T>` adalah repository generik untuk menyimpan item dengan kunci bertipe `String`. Fungsi pengambil kunci diterima melalui `Function<T, String>`. Data disimpan dalam `LinkedHashMap`, pencarian menghasilkan `Optional<T>`, dan `cariSemua()` mengembalikan salinan yang tidak dapat diubah.

### 3.2. `Buku.java`

`Buku` menyimpan nomor induk, judul, penulis, stok, dan daftar bab. Stok awal negatif ditolak dan stok tidak dapat dikurangi jika sudah nol. `Bab` merupakan kelas di dalam `Buku` dan dibuat melalui `tambahBab`, menerapkan hubungan komposisi.

### 3.3. `LibraryService.java`

Layanan ini mengatur katalog, anggota, peminjaman, dan batas pinjam. Operasi fungsional Java Stream digunakan untuk menyaring buku tersedia, menggabungkan judul, serta menghitung jumlah buku per penulis. Kondisi gagal ditangani dengan exception domain.

### 3.4. `PerpustakaanService.java` dan `Main.java`

`PerpustakaanService` menangani masukan menu, peminjaman, dan tampilan laporan fungsional. `Main` menyediakan menu interaktif dan mengekspor laporan buku ke `laporan_buku.txt`.

### 3.5. Exception dan pengujian

Exception domain memisahkan kondisi anggota tidak terdaftar, buku tidak ditemukan, stok habis, dan batas pinjam terlampaui. Pengujian pada `RepositoryTest` dan `LibraryServiceTest` memeriksa operasi repository serta aturan peminjaman.

## 4. Implementasi PHP

### 4.1. `src/model/Buku.php`

`Buku` memiliki data buku, stok, dan bab. Kelas `Bab` dibuat melalui `Buku::tambahBab()`, menggunakan properti `readonly`, serta tidak dapat diubah dari luar. Konstruktor menolak stok negatif dan pengurangan stok nol melempar `LogicException`.

### 4.2. `src/Repository/KoleksiBuku.php`

`KoleksiBuku` mengelola buku berdasarkan ISBN dan mengimplementasikan `Countable`. Selain simpan, cari, dan hapus, kelas ini menyediakan `filter`, `map`, `jumlahkan`, dan `kelompokkan` menggunakan callback.

### 4.3. `src/service/LibraryService.php`

Layanan ini mengelola buku dan anggota, memproses peminjaman, menjaga stok, serta menegakkan batas pinjam. Laporan koleksi memanfaatkan operasi repository untuk menyaring buku tersedia, menggabungkan judul, dan menghitung koleksi per penulis.

### 4.4. `src/service/PerpustakaanService.php` dan `vendor/main.php`

`PerpustakaanService` menampilkan laporan fungsional. `vendor/main.php` menjalankan demo peminjaman, memperlihatkan kondisi berhasil maupun gagal, dan menulis `vendor/laporan_buku.txt`.

### 4.5. Exception dan pengujian

Exception PHP mengikuti hierarki `PerpustakaanException`. Test pada `test/` mencakup repository, validasi stok, peminjaman, batas pinjam, dan kondisi exception.

## 5. Cara Menjalankan

### 5.1. Java

Jalankan perintah berikut dari folder `java`:

```powershell
mvn clean compile
mvn test
mvn exec:java
```

Hasil pengujian pada screenshot: **16 test, 0 failure, 0 error**.

### 5.2. PHP

Jalankan perintah berikut dari folder `php`:

```powershell
 composer require --dev phpunit/phpunit
 ./vendor/bin/phpunit tests
 php main.php
```

Hasil pengujian yang diverifikasi: **29 test, 41 assertions, seluruhnya lulus**. Demo menampilkan proses peminjaman dan laporan, kemudian menyimpan hasilnya ke `vendor/laporan_buku.txt`.

## 6. Hasil Eksekusi Program

Screenshot berikut merupakan bukti proses build, pengujian, dan hasil run yang tersedia di folder `images/`.

### 6.1. Java - Build

![Hasil kompilasi Java](images/RunJava1.png)

### 6.2. Java - Pengujian

![Hasil pengujian Java](images/RunJava2.png)

### 6.3. Java - Eksekusi dan ekspor laporan

![Hasil eksekusi Java](images/RunJava3.png)

### 6.4. PHP - Eksekusi demo dan laporan fungsional

![Hasil eksekusi PHP](images/RunPhp.png)

## 7. Kesimpulan

Praktikum ini menunjukkan pengelolaan data perpustakaan melalui collection dan repository pada dua bahasa. Java menggunakan repository generik serta operasi Stream, sedangkan PHP menggunakan koleksi `Countable` dan callback untuk filter, map, agregasi, serta pengelompokan. Aturan stok dan peminjaman dilindungi validasi serta exception domain, dan perilaku program diverifikasi melalui pengujian unit.