# Perpustakaan Buku Digital

Aplikasi web CRUD sederhana untuk mengelola data buku perpustakaan, dibangun dengan
**CodeIgniter 3** dan **MySQL**. Dilengkapi fitur login/session, pencarian, dan pagination.

## Fitur

- ✅ Create, Read, Update, Delete (CRUD) data buku
- ✅ Login & session admin (halaman data dilindungi)
- ✅ Searching (judul, penulis, penerbit, kategori)
- ✅ Pagination

## Teknologi

- PHP 7.4+ / 8.x (CodeIgniter 3.x kompatibel dengan PHP 8)
- MySQL / MariaDB
- Bootstrap 5 (disertakan lokal di `assets/`, tidak perlu internet)

## Cara Install (Lokal, misal dengan XAMPP / Laragon)

1. **Clone / extract project** ke folder web server, misal:
   ```
   htdocs/perpus-digital   (XAMPP)
   www/perpus-digital      (Laragon)
   ```

2. **Buat database** dengan mengimpor file SQL yang tersedia:
   ```
   database/perpus_digital.sql
   ```
   Bisa lewat phpMyAdmin (Import) atau command line:
   ```bash
   mysql -u root -p < database/perpus_digital.sql
   ```
   Ini akan otomatis membuat database `perpus_digital` beserta tabel dan data contoh.

3. **Atur koneksi database** di `application/config/database.php` bila perlu
   (default sudah sesuai XAMPP/Laragon standar: host `localhost`, user `root`, password kosong).

4. **Atur base_url** di `application/config/config.php`:
   ```php
   $config['base_url'] = 'http://localhost/perpus-digital/';
   ```
   Sesuaikan dengan folder/domain project di server kamu.

5. **Akses aplikasi** lewat browser:
   ```
   http://localhost/perpus-digital/
   ```

6. **Login** dengan akun default:
   - Username: `admin`
   - Password: `admin123`

## Struktur Folder Penting

```
perpus-digital/
├── application/
│   ├── config/          -> konfigurasi (database, base_url, routes, dll)
│   ├── controllers/     -> Auth.php (login/session), Buku.php (CRUD, search, pagination)
│   ├── core/             -> MY_Controller.php (proteksi session)
│   ├── models/           -> User_model.php, Buku_model.php
│   └── views/            -> tampilan (login, daftar buku, form tambah/edit)
├── assets/               -> Bootstrap CSS/JS (lokal, tanpa CDN)
├── database/
│   └── perpus_digital.sql
├── docs/                 -> screenshot hasil tampilan
├── system/                -> core framework CodeIgniter 3 (jangan diubah)
├── LAPORAN.md
└── README.md
```

## Menjalankan Tanpa XAMPP (PHP Built-in Server, untuk testing cepat)

```bash
php -S localhost:8080
```
Lalu buka `http://localhost:8080/index.php/auth` di browser.
(Jika pakai cara ini, set `$config['base_url'] = 'http://localhost:8080/';`
dan `$config['index_page'] = 'index.php';`)

## Catatan Keamanan

- Password disimpan ter-hash (bcrypt) di database, bukan plain text.
- Ganti password default `admin123` sebelum digunakan di lingkungan produksi.
- File `application/config/config.php` berisi `encryption_key` untuk keperluan session;
  ganti dengan string acak Anda sendiri saat deploy ke server publik.
