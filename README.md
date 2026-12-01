# Learn Laravel: Praktikum Pemrograman Web 2

Repositori ini memuat implementasi materi praktikum dan tugas perkuliahan Pemrograman Web 2 menggunakan framework Laravel 12. Proyek ini mencakup materi Routing, konsep arsitektur Model-View-Controller (MVC), serta mekanisme Autentikasi dan Otorisasi berbasis peran (Role-Based Access Control).

## Daftar isi
- Kebutuhan sistem
- Panduan instalasi dan menjalankan proyek
- Panduan membuat proyek dari awal
- Struktur modul dan rute aplikasi
- Pengujian otomatis

## Kebutuhan sistem
Pastikan perangkat Anda sudah terpasang:
- PHP >= 8.2 (dengan ekstensi `pdo_sqlite`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `curl`)
- Composer >= 2.2
- Git

## Panduan instalasi dan menjalankan proyek
Ikuti langkah-langkah berikut untuk menjalankan proyek yang telah di-clone:

1. **Clone repositori:**
   ```bash
   git clone https://github.com/hisyamsz/learn-laravel.git
   cd learn-laravel
   ```

2. **Pasang seluruh dependensi PHP via Composer:**
   ```bash
   composer install
   ```

3. **Salin berkas konfigurasi environment:**
   ```bash
   cp .env.example .env
   ```

4. **Generate kunci aplikasi:**
   ```bash
   php artisan key:generate
   ```

5. **Inisialisasi basis data dan migrasi:**
   Proyek ini menggunakan basis data SQLite secara bawaan. Buat berkas database jika belum ada, kemudian jalankan migrasi tabel users:
   ```bash
   touch database/database.sqlite
   php artisan migrate:fresh
   ```

6. **Jalankan server pengembangan:**
   ```bash
   php artisan serve
   ```
   Aplikasi dapat diakses melalui peramban pada alamat `http://127.0.0.1:8000`.

## Panduan membuat proyek dari awal
Jika ingin membuat proyek serupa dari awal:

1. Buat proyek Laravel baru:
   ```bash
   composer create-project laravel/laravel learn-laravel
   cd learn-laravel
   ```

2. Tambahkan kolom `role` pada skema tabel users di berkas migrasi `database/migrations/0001_01_01_000000_create_users_table.php`:
   ```php
   $table->string('role')->default('mahasiswa');
   ```

3. Daftarkan `'role'` ke properti `$fillable` pada Model `app/Models/User.php`.

4. Buat middleware otorisasi role:
   ```bash
   php artisan make:middleware CekRole
   ```
   Daftarkan alias `'role'` pada berkas `bootstrap/app.php`.

5. Buat model, controller, dan tampilan blade sesuai kebutuhan modul.

6. Daftarkan rute pada `routes/web.php` dan terapkan middleware `auth` serta `role:<nama_role>`.

## Struktur modul dan rute aplikasi

### 1. Pertemuan 13: Arsitektur Model-View-Controller (MVC)
* **Katalog Mata Kuliah**:
  * `GET /matakuliah` : Menampilkan tabel katalog mata kuliah aktif dan total akumulasi SKS.
  * `GET /matakuliah/{kode}` : Menampilkan kartu detail silabus mata kuliah (contoh: `/matakuliah/IF201`).
* **Direktori & Inventaris Laboratorium**:
  * `GET /laboratorium` : Menampilkan seluruh laboratorium komputer beserta total kapasitas PC.
  * `GET /laboratorium/status/{status?}` : Memfilter laboratorium berdasarkan status (`Tersedia` atau `Maintenance`).
  * `GET /laboratorium/detail/{kode}` : Menampilkan kartu detail spesifikasi dan fasilitas lab (contoh: `/laboratorium/detail/LAB-01`).

### 2. Pertemuan 14: Autentikasi dan Otorisasi Multi-Role
* **Sistem Portal Akademik**:
  * `GET & POST /register` : Form registrasi akun (pilihan role: `admin` atau `mahasiswa`).
  * `GET & POST /login` : Form autentikasi pengguna.
  * `POST /logout` : Keluar dari sesi aplikasi.
  * `GET /dashboard` : Halaman profil pengguna aktif (wajib login).
  * `GET /panel-admin` : Panel khusus role `admin` (role lain menerima HTTP 403 Forbidden).
  * `GET /krs-mahasiswa` : Panel khusus role `mahasiswa` (role lain menerima HTTP 403 Forbidden).
* **Portal E-Perpustakaan Kampus**:
  * `GET & POST /perpus/register` : Registrasi akun perpustakaan (pilihan role: `pustakawan` atau `anggota`).
  * `GET & POST /perpus/login` : Masuk ke sistem perpustakaan.
  * `POST /perpus/logout` : Keluar dari sesi perpustakaan.
  * `GET /perpus/dashboard` : Halaman dashboard perpustakaan (wajib login).
  * `GET /perpus/kelola-buku` : Akses khusus role `pustakawan` (role lain menerima HTTP 403).
  * `GET /perpus/pinjam-buku` : Akses khusus role `anggota` (role lain menerima HTTP 403).

### 3. Pertemuan 15: RESTful API & Portal Web Konsumen
* **RESTful API Data Mahasiswa (`/api/mahasiswa`)**:
  * `GET /api/mahasiswa` : Mengambil seluruh data mahasiswa (urutan `id` ascending, HTTP `200`).
  * `POST /api/mahasiswa` : Menambah data mahasiswa baru (`nim`, `nama`, `jurusan`, `ipk` -> HTTP `201` atau `422`).
  * `GET /api/mahasiswa/{id}` : Mengambil detail satu mahasiswa (HTTP `200` atau `404`).
  * `PUT|PATCH /api/mahasiswa/{id}` : Memperbarui data mahasiswa (HTTP `200`, `404`, atau `422`).
  * `DELETE /api/mahasiswa/{id}` : Menghapus data mahasiswa (HTTP `200` atau `404`).
* **RESTful API Katalog Buku E-Perpustakaan (`/api/buku`)**:
  * `GET /api/buku` : Mengambil seluruh katalog buku (urutan `id` ascending, HTTP `200`).
  * `POST /api/buku` : Menambah data buku baru (`kode_buku`, `judul_buku`, `penulis`, `stok` -> HTTP `201` atau `422`).
  * `GET /api/buku/{id}` : Mengambil detail satu buku (HTTP `200` atau `404`).
  * `PUT|PATCH /api/buku/{id}` : Memperbarui data atau stok buku (HTTP `200`, `404`, atau `422`).
  * `DELETE /api/buku/{id}` : Menghapus data buku (HTTP `200` atau `404`).
* **Portal Web Client (Fetch API)**:
  * `GET /client-mahasiswa` : Portal Konsumen RESTful API Mahasiswa (publik, mendukung `GET`, `POST`, `PUT`, `DELETE`).
  * `GET /perpus/katalog-api` : Portal Web Client Katalog Buku E-Perpustakaan (publik, mendukung `GET`, `POST`, `PUT`, `DELETE`, juga ditautkan dari `/perpus/dashboard`).
* **Migrasi & Seeding MySQL Lokal**:
  ```bash
  php artisan migrate
  php artisan db:seed --class=Pertemuan15Seeder
  ```

## Pengujian otomatis
Proyek ini dilengkapi pengujian fitur (Feature Tests) untuk memastikan seluruh rute, proteksi middleware, otorisasi role, alur autentikasi, dan layanan RESTful API bekerja sesuai spesifikasi.

Jalankan perintah berikut:
```bash
php artisan test
```
Seluruh 28 pengujian akan dijalankan secara otomatis dengan output status `PASS`.
