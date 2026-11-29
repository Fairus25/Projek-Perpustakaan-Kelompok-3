# Sistem Informasi Perpustakaan Sederhana

Aplikasi web pengelolaan perpustakaan berbasis **Laravel 13** yang dibuat sebagai Final Project (UAS) mata kuliah **Pemrograman Web Framework (SYS61645)**, S1 Sistem Informasi, Universitas Singaperbangsa Karawang.

## Identitas Kelompok

| Keterangan | Isi |
|---|---|
| Nama Kelompok | Kelompok 3 |
| Mata Kuliah | Pemrograman Web Framework (SYS61645) |
| Program Studi | S1 Sistem Informasi, Universitas Singaperbangsa Karawang |
| Dosen Pengampu | Billy Ibrahim Hasbi, S.Kom., M.Kom. |
| Repository | https://github.com/Fairus25/Projek-Perpustakaan-Kelompok-3 |

| No | Nama | NPM |
|---|---|---|
| 1 | Muhammad Imam Tamaam | 2410631250079 |
| 2 | Fairus Hakim Haramain | 2410631250091 |
| 3 | Rizal Ardiansyah | 2410631250074 |

## Deskripsi Aplikasi

Aplikasi ini membantu petugas perpustakaan mengelola data kategori, buku, anggota, serta transaksi peminjaman dan pengembalian buku. Akses ke aplikasi dibatasi dengan autentikasi dan pembagian peran (**Admin** dan **Petugas**). Satu transaksi peminjaman dapat memuat beberapa buku sekaligus, dengan stok yang berkurang saat dipinjam dan bertambah saat dikembalikan.

## Fitur Aplikasi

| Modul | Fitur |
|---|---|
| Authentication | Login, logout, proteksi halaman (hanya pengguna login) |
| User Management (Admin) | Lihat, tambah, ubah, hapus pengguna, menentukan role |
| Kategori | List, tambah, ubah, hapus (ditolak jika masih memiliki buku) |
| Buku | List, detail, tambah, ubah, hapus, menentukan kategori |
| Anggota | List, detail (beserta riwayat peminjaman), tambah, ubah, hapus |
| Peminjaman | Pinjam banyak buku sekaligus, jatuh tempo otomatis 7 hari, stok berkurang otomatis |
| Pengembalian | Catat tanggal kembali, status menjadi `returned`, stok bertambah, anti pengembalian ganda |
| Dashboard | Jumlah judul buku, total stok buku, jumlah anggota, jumlah peminjaman yang sedang berjalan |

## Hak Akses (RBAC)

| Fitur | Admin | Petugas |
|---|---|---|
| Login dan logout | Ya | Ya |
| Dashboard | Ya | Ya |
| Melihat dan mengelola kategori | Ya | Ya |
| Mengelola buku | Ya | Ya |
| Mengelola anggota | Ya | Ya |
| Mengelola peminjaman dan pengembalian | Ya | Ya |
| Mengelola akun pengguna | Ya | Tidak (HTTP 403) |

Pembatasan dilakukan di sisi server menggunakan middleware `auth`, `RoleMiddleware` (alias `role`), dan Gate `manage-users`, bukan hanya dengan menyembunyikan menu.

## Teknologi yang Digunakan

- PHP 8.3
- Laravel 13
- MySQL / MariaDB
- Composer 2.10
- Blade Template, Eloquent ORM
- Bootstrap 5 (CDN)
- Git dan GitHub

## Persyaratan Sistem

- PHP 8.3 atau lebih baru
- Composer
- MySQL atau MariaDB (contoh: XAMPP, Laragon)
- Git
- Browser modern

## Instalasi dan Konfigurasi

```bash
# 1. Clone repository
git clone https://github.com/Fairus25/Projek-Perpustakaan-Kelompok-3.git
cd Projek-Perpustakaan-Kelompok-3

# 2. Instal dependensi
composer install

# 3. Salin file environment dan buat application key
cp .env.example .env
php artisan key:generate
```

Buat database kosong bernama `Projek_Perpustakaan_Kelompok_3`, lalu sesuaikan `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=Projek_Perpustakaan_Kelompok_3
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migrasi, seeder, dan server:

```bash
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000` di browser.

## Akun Demo

Akun berikut dibuat oleh `UserSeeder` hanya untuk keperluan demonstrasi di lingkungan lokal.

| Role | Email | Password |
|---|---|---|
| Admin | admin@example.com | password123 |
| Petugas | petugas@example.com | password123 |

> Jangan memakai kredensial ini pada lingkungan produksi.

## Struktur Basis Data

| Tabel | Kolom Utama |
|---|---|
| `users` | id, name, email (unique), password (hash), role (`admin` / `petugas`, default `petugas`), timestamps |
| `categories` | id, name (unique), timestamps |
| `books` | id, title, author, year, stock (default 0), category_id (FK), timestamps |
| `members` | id, name, email (nullable, unique), phone, address (nullable), timestamps |
| `borrowings` | id, user_id (FK), member_id (FK), borrowed_at, due_date, returned_at (nullable), status (default `borrowed`), timestamps |
| `borrowing_details` | id, borrowing_id (FK), book_id (FK), timestamps. Unik pada pasangan `borrowing_id` + `book_id` |

### Relasi

| Relasi | Jenis | Aturan Hapus |
|---|---|---|
| Category - Book | One-to-Many | `restrictOnDelete` |
| User - Borrowing | One-to-Many | `restrictOnDelete` |
| Member - Borrowing | One-to-Many | `restrictOnDelete` |
| Borrowing - Book | Many-to-Many melalui `borrowing_details` | `borrowing_id` cascade, `book_id` restrict |

## Aturan Bisnis

- Peminjaman wajib memilih anggota dan minimal satu buku.
- Buku dengan stok 0 tidak tampil di form peminjaman dan tidak dapat dipinjam.
- Transaksi peminjaman dijalankan dalam `DB::transaction()` dengan `lockForUpdate()`. Jika satu buku bermasalah, seluruh transaksi dibatalkan (rollback) dan stok buku lain tidak berkurang.
- Jatuh tempo otomatis 7 hari dari tanggal peminjaman.
- Pengembalian mengisi `returned_at`, mengubah status menjadi `returned`, dan menambah stok setiap buku. Transaksi yang sudah dikembalikan tidak dapat diproses ulang.
- Kategori, buku, dan anggota yang masih memiliki relasi (buku atau riwayat peminjaman) tidak dapat dihapus.
- Admin tidak dapat menghapus akunnya sendiri, dan pengguna yang pernah mencatat peminjaman tidak dapat dihapus.

## Asumsi Sistem

1. Setiap buku dalam satu transaksi dipinjam sebanyak **1 eksemplar**, karena tabel `borrowing_details` tidak memiliki kolom `quantity`.
2. Pengembalian dilakukan **untuk seluruh buku** dalam satu transaksi sekaligus.
3. Fitur denda keterlambatan tidak termasuk dalam cakupan proyek.
4. Role hanya bernilai `admin` atau `petugas`. Role ditentukan oleh admin melalui User Management.

## Pengujian

Pengujian fungsional manual dilakukan terhadap 15 skenario: proteksi halaman, login, data master, validasi form, peminjaman, detail, dashboard, pengembalian, anti pengembalian ganda, rollback saat stok habis, otorisasi petugas (HTTP 403), akses admin, proteksi hapus data terpakai, dan logout. Seluruh skenario berstatus **Pass**.

## Pembagian Tugas

| Anggota | Branch | Tanggung Jawab |
|---|---|---|
| Muhammad Imam Tamaam | `feat/auth-users` | Fondasi database (migration, model, seeder), autentikasi, RoleMiddleware, Gate `manage-users`, User Management |
| Fairus Hakim Haramain | `feat/master-data` | Layout utama (Bootstrap 5), CRUD Kategori, CRUD Buku, CRUD Anggota |
| Rizal Ardiansyah | `feat/borrowing-dashboard` | Transaksi peminjaman, pengembalian, dashboard statistik |
| Semua anggota | `docs/laporan` | Cross-testing, README, laporan PDF, presentasi |

Seluruh pengembangan dilakukan pada branch masing-masing dan digabungkan ke `main` melalui Pull Request. Bukti kontribusi dapat diperiksa dengan `git shortlog -sn`.

## Screenshot

> Tambahkan screenshot ke folder `docs/screenshots/` lalu tautkan di sini.

<!--
![Login](docs/screenshots/login.png)
![Dashboard](docs/screenshots/dashboard.png)
![Buku](docs/screenshots/books.png)
![Anggota](docs/screenshots/members.png)
![Peminjaman](docs/screenshots/borrowings.png)
-->

## Lisensi

Proyek ini dibuat untuk keperluan akademik.
