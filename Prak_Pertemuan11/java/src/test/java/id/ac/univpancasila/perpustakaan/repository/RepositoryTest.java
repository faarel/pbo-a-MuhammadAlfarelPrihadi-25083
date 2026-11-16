package id.ac.univpancasila.perpustakaan.repository;

import id.ac.univpancasila.perpustakaan.exception.AnggotaTidakDitemukanException;
import id.ac.univpancasila.perpustakaan.exception.BukuTidakDitemukanException;
import id.ac.univpancasila.perpustakaan.service.LibraryService;
import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.DisplayName;
import org.junit.jupiter.api.Test;

import java.util.List;
import java.util.Optional;

import static org.junit.jupiter.api.Assertions.assertEquals;
import static org.junit.jupiter.api.Assertions.assertFalse;
import static org.junit.jupiter.api.Assertions.assertThrows;
import static org.junit.jupiter.api.Assertions.assertTrue;

class RepositoryTest {

    record Buku(String isbn, String judul) {}

    private Repository<Buku> repo;

    @BeforeEach
    void siapkan() {
        repo = new Repository<>(Buku::isbn);
    }

    @Test
    @DisplayName("Item yang disimpan dapat ditemukan kembali")
    void simpanLaluTemukan() {
        repo.simpan(new Buku("978-1", "PBO"));

        Optional<Buku> hasilCari = repo.cariById("978-1");

        assertTrue(hasilCari.isPresent(), "Buku seharusnya ditemukan");
        assertEquals("PBO", hasilCari.get().judul(), "Judul buku tidak sesuai");
    }

    @Test
    @DisplayName("Mencari id yang tidak ada mengembalikan Optional kosong")
    void cariYangTidakAda() {
        assertTrue(repo.cariById("ISBN-KOSONG").isEmpty());
    }

    @Test
    @DisplayName("Item yang dihapus tidak dapat ditemukan lagi")
    void hapusItem() {
        repo.simpan(new Buku("978-2", "Struktur Data"));

        assertTrue(repo.hapus("978-2"));
        assertTrue(repo.cariById("978-2").isEmpty());
    }

    @Test
    @DisplayName("Repository baru berisi nol item")
    void repositoryKosong() {
        assertEquals(0, repo.jumlah());
        assertTrue(repo.cariSemua().isEmpty());
    }

    @Test
    @DisplayName("Koleksi cariSemua tidak dapat diubah dari luar")
    void koleksiTidakBocor() {
        repo.simpan(new Buku("978-1", "PBO"));
        List<Buku> hasilList = repo.cariSemua();

        assertThrows(UnsupportedOperationException.class,
                () -> hasilList.add(new Buku("978-9", "Buku Uji")));
    }

    @Test
    @DisplayName("Menyimpan kunci yang sama menimpa data lama")
    void simpanKunciSamaMenimpaData() {
        repo.simpan(new Buku("978-3", "Buku Versi Lama"));
        repo.simpan(new Buku("978-3", "Buku Versi Revisi"));

        assertEquals(1, repo.jumlah());
        assertEquals("Buku Versi Revisi", repo.cariById("978-3").orElseThrow().judul());
    }

    @Test
    @DisplayName("Menghapus ID yang tidak ada mengembalikan false")
    void hapusItemTidakAdaMengembalikanFalse() {
        assertFalse(repo.hapus("ISBN-TIDAK-ADA"));
    }

    @Test
    @DisplayName("ISBN buku yang tidak terdaftar melempar exception")
    void exceptionPinjamBukuTidakAda() {
        LibraryService service = new LibraryService();
        service.daftarkanAnggota("ANG-001");

        assertThrows(BukuTidakDitemukanException.class,
                () -> service.pinjam("ANG-001", "ISBN-NGASAL"));
    }

    @Test
    @DisplayName("ID anggota yang tidak terdaftar melempar exception")
    void exceptionPinjamAnggotaTidakAda() {
        LibraryService service = new LibraryService();

        assertThrows(AnggotaTidakDitemukanException.class,
                () -> service.pinjam("ANG-NGASAL", "978-1"));
    }
}
