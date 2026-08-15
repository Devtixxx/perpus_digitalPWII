# Panduan Langkah-Langkah Pembuatan Web dengan Vibe Coding
## (Untuk Bahan Recording Poin 3)

Dokumen ini berisi ringkasan alur kerja "vibe coding" (membangun aplikasi dengan bantuan AI/asisten
coding) yang dipakai untuk membuat aplikasi **Perpustakaan Buku Digital** ini. Gunakan sebagai skrip/
panduan saat merekam layar.

---

## Langkah 1 — Menentukan Kebutuhan Aplikasi
Sebelum mulai coding, tentukan dulu:
- Nama aplikasi: Perpustakaan Buku Digital
- Fitur wajib: CRUD, Session, Searching, Pagination
- Teknologi: CodeIgniter 3 + MySQL

*(Di recording: tunjukkan soal UAS / requirement yang diberikan dosen)*

## Langkah 2 — Menyiapkan Framework
- Download/clone CodeIgniter 3 (`system/` + `index.php`)
- Struktur folder MVC: `application/controllers`, `application/models`, `application/views`

*(Di recording: tunjukkan struktur folder CodeIgniter 3 yang sudah di-extract)*

## Langkah 3 — Merancang Database
- Membuat ERD sederhana: tabel `users` (untuk login) dan tabel `buku` (data utama)
- Menuliskan query `CREATE TABLE` dan data contoh (dummy)
- Import ke MySQL lewat phpMyAdmin / CLI

*(Di recording: tunjukkan file `database/perpus_digital.sql` dan proses import ke phpMyAdmin)*

## Langkah 4 — Konfigurasi Awal CodeIgniter
- Edit `application/config/database.php` (host, user, password, nama DB)
- Edit `application/config/config.php` (base_url, encryption_key)
- Edit `application/config/autoload.php` (autoload database, session, form_validation, pagination)
- Edit `application/config/routes.php` (default_controller)

*(Di recording: tunjukkan tiap file config yang diubah, jelaskan fungsinya)*

## Langkah 5 — Membuat Model
- `User_model.php`: query untuk cek username & verifikasi password (bcrypt)
- `Buku_model.php`: query CRUD + query pencarian (`LIKE`) + query dengan `LIMIT`/`OFFSET` untuk pagination

*(Di recording: jelaskan tiap fungsi model satu per satu)*

## Langkah 6 — Membuat Controller
- `Auth.php`: menangani login, set session, logout (destroy session)
- `MY_Controller.php` (di folder `core`): base controller yang mengecek session sebelum
  mengizinkan akses ke controller lain (proteksi halaman)
- `Buku.php`: CRUD (create, store, edit, update, delete) + fungsi `index()` yang menggabungkan
  pencarian dan pagination

*(Di recording: jelaskan alur request — misalnya saat submit form tambah buku, request masuk ke
`store()`, divalidasi, lalu disimpan lewat model)*

## Langkah 7 — Membuat View
- Template `header.php` / `footer.php` agar tidak duplikasi kode
- `auth/login.php`: form login
- `buku/index.php`: tabel data + search bar + pagination
- `buku/create.php` & `buku/edit.php`: form tambah/edit

*(Di recording: tunjukkan tampilan Bootstrap yang dipakai untuk mempercantik UI)*

## Langkah 8 — Testing Fitur Satu per Satu
- Test login dengan akun benar & salah
- Test akses halaman tanpa login (harus ditolak/redirect)
- Test tambah, edit, hapus data
- Test pencarian dengan berbagai kata kunci
- Test pindah halaman pagination

*(Di recording: ini bagian paling penting — tunjukkan LANGSUNG di browser setiap fitur berjalan)*

## Langkah 9 — Debugging (jika ada error)
- Jelaskan error yang ditemukan (misal: query salah, session tidak tersimpan) dan cara memperbaikinya
- Menunjukkan proses trial-and-error adalah bagian normal dari vibe coding

## Langkah 10 — Finalisasi & Dokumentasi
- Screenshot tiap fitur untuk laporan
- Menulis README (cara install & konfigurasi)
- Push ke GitHub/GitLab

---

## Tips Presentasi Recording
1. Rekam dengan resolusi minimal 1280x720, suara jelas.
2. Mulai dengan pembukaan singkat: nama, NIM, judul tugas.
3. Tunjukkan kode SAMBIL dijelaskan (jangan cuma dibaca cepat).
4. Tunjukkan aplikasi berjalan nyata di browser (bukan cuma kode).
5. Tutup dengan kesimpulan singkat: fitur apa saja yang sudah berhasil diimplementasikan.
