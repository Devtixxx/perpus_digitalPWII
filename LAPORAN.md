# Laporan Singkat
## Aplikasi Web Perpustakaan Buku Digital

**Framework:** CodeIgniter 3 (PHP)
**Database:** MySQL / MariaDB
**Frontend:** Bootstrap 5 (di-hosting lokal di folder `assets/`, tidak bergantung CDN)

---

## 1. Deskripsi Singkat

Aplikasi ini adalah sistem manajemen data buku untuk perpustakaan digital. Admin dapat login,
lalu mengelola data buku (tambah, lihat, ubah, hapus), mencari buku berdasarkan judul/penulis/
penerbit/kategori, dan menavigasi data yang banyak lewat pagination.

## 2. Fitur yang Diimplementasikan

| No | Fitur | Keterangan |
|----|-------|------------|
| 1 | **Create** | Tambah data buku baru melalui form (`/buku/create` → `/buku/store`) |
| 2 | **Read** | Menampilkan daftar buku dalam tabel (`/buku`) |
| 3 | **Update** | Edit data buku melalui form (`/buku/edit/{id}` → `/buku/update/{id}`) |
| 4 | **Delete** | Hapus data buku dengan konfirmasi (`/buku/delete/{id}`) |
| 5 | **Session** | Login/logout admin menggunakan CI Session Library; halaman buku dilindungi (redirect ke login jika belum login) |
| 6 | **Searching** | Pencarian multi-kolom (judul, penulis, penerbit, kategori) via query string `?keyword=` |
| 7 | **Pagination** | Menggunakan CI Pagination Library, 5 data per halaman, kompatibel dengan keyword pencarian |

## 3. Struktur Database

**Database:** `perpus_digital`

### Tabel `users`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT, AUTO_INCREMENT, PK | |
| username | VARCHAR(50), UNIQUE | |
| password | VARCHAR(255) | di-hash dengan bcrypt (`password_hash`) |
| nama_lengkap | VARCHAR(100) | |
| created_at | DATETIME | |

### Tabel `buku`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT, AUTO_INCREMENT, PK | |
| judul | VARCHAR(150) | |
| penulis | VARCHAR(100) | |
| penerbit | VARCHAR(100) | |
| tahun_terbit | YEAR | |
| kategori | VARCHAR(50) | |
| stok | INT | |
| sinopsis | TEXT | |
| created_at / updated_at | DATETIME | |

File SQL lengkap (struktur + data contoh) ada di `database/perpus_digital.sql`.

## 4. Konfigurasi Web

| Item | Nilai |
|------|-------|
| Base URL | Diatur di `application/config/config.php` (`$config['base_url']`) — sesuaikan dengan folder/domain saat deploy, contoh: `http://localhost/perpus-digital/` |
| Nama Database | `perpus_digital` |
| Host DB | `localhost` |
| Username DB (default XAMPP/Laragon) | `root` |
| Password DB (default) | *(kosong)* |
| Driver DB | `mysqli` |
| Login default | username: `admin` / password: `admin123` |

Detail lengkap cara instalasi ada di `README.md`.

## 5. Screenshot Hasil Tampilan

### a. Halaman Login (Session)
![Login](docs/01_login.png)

### b. Halaman Daftar Buku (Read + Search bar + Pagination)
![Daftar Buku](docs/02_daftar_buku.png)

### c. Form Tambah Buku (Create)
![Form Tambah](docs/03_tambah_buku.png)

### d. Setelah Buku Berhasil Ditambahkan
![Setelah Tambah](docs/04_setelah_tambah.png)

### e. Fitur Searching
![Searching](docs/05_searching.png)

### f. Form Edit Buku (Update)
![Form Edit](docs/06_edit_buku.png)

### g. Setelah Buku Berhasil Diperbarui
![Setelah Update](docs/07_setelah_update.png)

### h. Fitur Pagination (Halaman 2)
![Pagination](docs/08_pagination_hal2.png)

### i. Setelah Logout (Session Dihancurkan, Kembali ke Login)
![Setelah Logout](docs/09_setelah_logout.png)

## 6. Pengujian yang Dilakukan

Seluruh fitur telah diuji secara langsung (bukan hanya cek sintaks) dengan menjalankan
aplikasi pada PHP built-in server + MySQL, mencakup:
- Login dengan kredensial benar/salah
- Akses halaman terproteksi tanpa login (harus redirect)
- Tambah, lihat, ubah, dan hapus data buku
- Pencarian dengan kata kunci yang cocok dan tidak cocok
- Navigasi antar halaman pagination
- Logout (session destroy) dan verifikasi akses ditolak setelahnya

## 7. Catatan Tambahan

- Password admin di-hash menggunakan `password_hash()` (bcrypt), bukan disimpan plain text.
- Validasi input dilakukan di sisi server menggunakan CI Form Validation Library.
- Aset front-end (Bootstrap CSS/JS, Bootstrap Icons) disertakan secara lokal di folder
  `assets/` sehingga aplikasi tidak bergantung pada koneksi internet saat presentasi/demo.
