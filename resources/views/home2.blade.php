<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Indeks Routing Laravel (Pertemuan 13 - 17)</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            color: #1e293b;
            background: #f6f7f9;
            line-height: 1.5;
        }
        .layout {
            display: flex;
            max-width: 1080px;
            margin: 0 auto;
            padding: 24px 16px;
            gap: 24px;
            align-items: flex-start;
        }
        .sidebar {
            width: 220px;
            flex-shrink: 0;
            background: #fff;
            border: 1px solid #d5dbe3;
            padding: 16px;
            position: sticky;
            top: 20px;
            font-family: sans-serif;
            font-size: 14px;
        }
        .sidebar h2 {
            margin: 0 0 10px;
            font-size: 14px;
            color: #1f4e5f;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .sidebar ul {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .sidebar li {
            margin-bottom: 6px;
        }
        .sidebar a {
            color: #1e293b;
            text-decoration: none;
            display: block;
            padding: 4px 6px;
            border-left: 3px solid transparent;
        }
        .sidebar a:hover {
            border-left-color: #1f4e5f;
            background: #eef4f6;
        }
        .sesi {
            margin-top: 14px;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
            font-size: 12px;
            color: #475569;
        }
        .main {
            flex: 1;
            min-width: 0;
        }
        header {
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #1f4e5f;
        }
        header h1 {
            margin: 0 0 4px;
            font-size: 24px;
            color: #1f4e5f;
        }
        header p {
            margin: 0;
            font-family: sans-serif;
            font-size: 14px;
            color: #475569;
        }
        .modul {
            background: #fff;
            border: 1px solid #d5dbe3;
            border-left: 4px solid #1f4e5f;
            padding: 16px 20px;
            margin-bottom: 18px;
        }
        .modul h2 {
            margin: 0 0 12px;
            font-size: 18px;
            color: #1f4e5f;
        }
        .grup {
            margin-top: 14px;
        }
        .grup h3 {
            margin: 0 0 8px;
            font-family: sans-serif;
            font-size: 13px;
            color: #334155;
            background: #f1f5f9;
            padding: 5px 10px;
            border: 1px solid #e2e8f0;
        }
        .rute-list {
            list-style: none;
            margin: 0;
            padding: 0;
            font-family: sans-serif;
            font-size: 13px;
        }
        .rute-item {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 12px;
            align-items: baseline;
            padding: 7px 4px;
            border-bottom: 1px dashed #dde3ea;
        }
        .rute-item:last-child {
            border-bottom: none;
        }
        .method {
            display: inline-block;
            min-width: 58px;
            text-align: center;
            font-family: monospace;
            font-size: 12px;
            font-weight: bold;
            padding: 1px 6px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #1f4e5f;
        }
        .method-write {
            background: #fef9c3;
            border-color: #eab308;
            color: #713f12;
        }
        .method-delete {
            background: #fee2e2;
            border-color: #f87171;
            color: #7f1d1d;
        }
        .path {
            font-family: monospace;
            font-size: 13px;
            min-width: 240px;
        }
        .path a {
            color: #0f4c81;
            text-decoration: underline;
        }
        .desc {
            flex: 1;
            color: #475569;
        }
        .catatan {
            margin: 12px 0 0;
            padding: 8px 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-family: sans-serif;
            font-size: 13px;
            color: #334155;
        }
        code {
            font-family: monospace;
            background: #eef2f6;
            padding: 1px 4px;
        }
        @media (max-width: 760px) {
            .layout {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                position: static;
            }
            .path {
                min-width: 0;
            }
        }
    </style>
</head>
<body>
    <div class="layout">
        <aside class="sidebar">
            <h2>Daftar modul</h2>
            <ul>
                <li><a href="#p13">Pertemuan 13: MVC</a></li>
                <li><a href="#p14">Pertemuan 14: Auth &amp; Role</a></li>
                <li><a href="#p15">Pertemuan 15: RESTful API</a></li>
                <li><a href="#p16">Pertemuan 16: Uji &amp; Debug</a></li>
                <li><a href="#p17">Pertemuan 17: Laporan Web</a></li>
            </ul>
            <div class="sesi">
                <strong>Sesi aktif:</strong><br>
                @auth
                    {{ Auth::user()->name }}<br>
                    <code>{{ Auth::user()->email }}</code><br>
                    Role: <code>{{ Auth::user()->role }}</code>
                @else
                    Belum login
                @endauth
            </div>
        </aside>

        <main class="main">
            <header>
                <h1>Indeks routing Pemrograman Web 2</h1>
                <p>Kumpulan alamat URL praktikum dan tugas Laravel dari Pertemuan 13 sampai Pertemuan 17.</p>
            </header>

            <section id="p13" class="modul">
                <h2>Pertemuan 13: Penggunaan konsep MVC pada Laravel</h2>

                <div class="grup">
                    <h3>Materi: Data mahasiswa (Model, View, Controller)</h3>
                    <ul class="rute-list">
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/mahasiswa') }}">/mahasiswa</a></span>
                            <span class="desc">Daftar mahasiswa dari Model statis.</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/mahasiswa/2410114001') }}">/mahasiswa/2410114001</a></span>
                            <span class="desc">Detail mahasiswa berdasarkan parameter NIM.</span>
                        </li>
                    </ul>
                </div>

                <div class="grup">
                    <h3>Latihan 13.5: Katalog mata kuliah program studi</h3>
                    <ul class="rute-list">
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/matakuliah') }}">/matakuliah</a></span>
                            <span class="desc">Daftar mata kuliah aktif dan total SKS.</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/matakuliah/IF201') }}">/matakuliah/IF201</a></span>
                            <span class="desc">Detail silabus mata kuliah IF201.</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/matakuliah/IF305') }}">/matakuliah/IF305</a></span>
                            <span class="desc">Detail silabus mata kuliah IF305.</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/matakuliah/IF999') }}">/matakuliah/IF999</a></span>
                            <span class="desc">Simulasi kode tidak tersedia (HTTP 404).</span>
                        </li>
                    </ul>
                </div>

                <div class="grup">
                    <h3>Tugas 13.6: Direktori dan inventaris laboratorium komputer</h3>
                    <ul class="rute-list">
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/laboratorium') }}">/laboratorium</a></span>
                            <span class="desc">Semua ruang laboratorium dan total unit PC.</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/laboratorium/status/Tersedia') }}">/laboratorium/status/Tersedia</a></span>
                            <span class="desc">Filter laboratorium dengan status Tersedia.</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/laboratorium/status/Maintenance') }}">/laboratorium/status/Maintenance</a></span>
                            <span class="desc">Filter laboratorium dengan status Sedang Maintenance.</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/laboratorium/detail/LAB-01') }}">/laboratorium/detail/LAB-01</a></span>
                            <span class="desc">Detail fasilitas ruang LAB-01.</span>
                        </li>
                    </ul>
                </div>
            </section>

            <section id="p14" class="modul">
                <h2>Pertemuan 14: Autentikasi dan otorisasi pada aplikasi web</h2>

                <div class="grup">
                    <h3>Latihan 14: Portal akademik multi-role</h3>
                    <ul class="rute-list">
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/register') }}">/register</a></span>
                            <span class="desc">Form registrasi (<code>POST /register</code>, role <code>admin</code> atau <code>mahasiswa</code>).</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/login') }}">/login</a></span>
                            <span class="desc">Form login (<code>POST /login</code>, nama rute <code>login</code>).</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/dashboard') }}">/dashboard</a></span>
                            <span class="desc">Dashboard pengguna aktif (wajib login).</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/panel-admin') }}">/panel-admin</a></span>
                            <span class="desc">Khusus role <code>admin</code>, role lain ditolak dengan HTTP 403.</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/krs-mahasiswa') }}">/krs-mahasiswa</a></span>
                            <span class="desc">Khusus role <code>mahasiswa</code>, role lain ditolak dengan HTTP 403.</span>
                        </li>
                        <li class="rute-item">
                            <span class="method method-write">POST</span>
                            <span class="path">/logout</span>
                            <span class="desc">Keluar sesi melalui tombol Logout di <code>/dashboard</code>.</span>
                        </li>
                    </ul>
                </div>

                <div class="grup">
                    <h3>Tugas 14: Portal E-Perpustakaan kampus</h3>
                    <ul class="rute-list">
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/perpus/register') }}">/perpus/register</a></span>
                            <span class="desc">Form registrasi (<code>POST /perpus/register</code>, role <code>pustakawan</code> atau <code>anggota</code>).</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/perpus/login') }}">/perpus/login</a></span>
                            <span class="desc">Form login perpustakaan (<code>POST /perpus/login</code>).</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/perpus/dashboard') }}">/perpus/dashboard</a></span>
                            <span class="desc">Dashboard E-Perpustakaan (wajib login).</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/perpus/kelola-buku') }}">/perpus/kelola-buku</a></span>
                            <span class="desc">Khusus role <code>pustakawan</code> (HTTP 403 untuk role lain).</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/perpus/pinjam-buku') }}">/perpus/pinjam-buku</a></span>
                            <span class="desc">Khusus role <code>anggota</code> (HTTP 403 untuk role lain).</span>
                        </li>
                        <li class="rute-item">
                            <span class="method method-write">POST</span>
                            <span class="path">/perpus/logout</span>
                            <span class="desc">Keluar sesi melalui tombol Logout di <code>/perpus/dashboard</code>.</span>
                        </li>
                    </ul>
                </div>
            </section>

            <section id="p15" class="modul">
                <h2>Pertemuan 15: RESTful API pada aplikasi web</h2>

                <div class="grup">
                    <h3>Latihan 15: RESTful API mahasiswa dan portal web client</h3>
                    <ul class="rute-list">
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/client-mahasiswa') }}">/client-mahasiswa</a></span>
                            <span class="desc">Halaman Web Client yang memanggil API dengan Fetch API.</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/api/mahasiswa') }}">/api/mahasiswa</a></span>
                            <span class="desc">Ambil daftar mahasiswa dalam format JSON (200 OK).</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/api/mahasiswa/1') }}">/api/mahasiswa/1</a></span>
                            <span class="desc">Ambil detail 1 mahasiswa berdasarkan ID (200 atau 404).</span>
                        </li>
                        <li class="rute-item">
                            <span class="method method-write">POST</span>
                            <span class="path">/api/mahasiswa</span>
                            <span class="desc">Tambah mahasiswa baru (201 Created atau 422).</span>
                        </li>
                        <li class="rute-item">
                            <span class="method method-write">PUT</span>
                            <span class="path">/api/mahasiswa/{id}</span>
                            <span class="desc">Ubah data mahasiswa (mendukung <code>PUT</code> dan <code>PATCH</code>).</span>
                        </li>
                        <li class="rute-item">
                            <span class="method method-delete">DELETE</span>
                            <span class="path">/api/mahasiswa/{id}</span>
                            <span class="desc">Hapus data mahasiswa berdasarkan ID (200 atau 404).</span>
                        </li>
                    </ul>
                </div>

                <div class="grup">
                    <h3>Tugas 15: RESTful API katalog buku E-Perpustakaan</h3>
                    <ul class="rute-list">
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/perpus/katalog-api') }}">/perpus/katalog-api</a></span>
                            <span class="desc">Halaman Web Client katalog buku perpustakaan (Fetch API).</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/api/buku') }}">/api/buku</a></span>
                            <span class="desc">Ambil seluruh koleksi buku dalam format JSON (200 OK).</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/api/buku/1') }}">/api/buku/1</a></span>
                            <span class="desc">Ambil detail 1 buku berdasarkan ID (200 atau 404).</span>
                        </li>
                        <li class="rute-item">
                            <span class="method method-write">POST</span>
                            <span class="path">/api/buku</span>
                            <span class="desc">Tambah buku baru dengan validasi unik <code>kode_buku</code> (201 atau 422).</span>
                        </li>
                        <li class="rute-item">
                            <span class="method method-write">PUT</span>
                            <span class="path">/api/buku/{id}</span>
                            <span class="desc">Perbarui data atau stok buku (mendukung <code>PUT</code> dan <code>PATCH</code>).</span>
                        </li>
                        <li class="rute-item">
                            <span class="method method-delete">DELETE</span>
                            <span class="path">/api/buku/{id}</span>
                            <span class="desc">Hapus data buku berdasarkan ID (200 atau 404).</span>
                        </li>
                    </ul>
                </div>
            </section>

            <section id="p16" class="modul">
                <h2>Pertemuan 16: Teknik pengujian dan debugging pada aplikasi web</h2>

                <div class="grup">
                    <h3>Latihan 16.4: Kalkulator IP mahasiswa (error handling dan debugging)</h3>
                    <ul class="rute-list">
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/uji-nilai') }}">/uji-nilai</a></span>
                            <span class="desc">Daftar skenario pengujian perhitungan IP mahasiswa.</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/uji-nilai/hitung/2310114017976') }}">/uji-nilai/hitung/2310114017976</a></span>
                            <span class="desc">Skenario normal untuk menghitung IP semester dan kuota SKS.</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/uji-nilai/hitung/2410114003') }}">/uji-nilai/hitung/2410114003</a></span>
                            <span class="desc">Skenario error handling <code>try-catch</code> dan <code>Log::error()</code> saat total SKS 0.</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/uji-nilai/hitung/2310114017976?debug=1') }}">/uji-nilai/hitung/2310114017976?debug=1</a></span>
                            <span class="desc">Skenario debugging dengan inspeksi variabel <code>dd()</code>.</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/uji-nilai/hitung/99999999') }}">/uji-nilai/hitung/99999999</a></span>
                            <span class="desc">Skenario halaman error 404 kustom di <code>resources/views/errors/404.blade.php</code>.</span>
                        </li>
                    </ul>
                </div>

                <p class="catatan">
                    <strong>Tugas 16 (Automated testing):</strong> jalankan <code>php artisan test</code> melalui terminal untuk menguji seluruh berkas test di <code>tests/Feature</code>.
                </p>
            </section>

            <section id="p17" class="modul">
                <h2>Pertemuan 17: Membuat laporan pada aplikasi web</h2>

                <div class="grup">
                    <h3>Latihan 17: Laporan kas dan transaksi himpunan mahasiswa</h3>
                    <ul class="rute-list">
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/laporan') }}">/laporan</a></span>
                            <span class="desc">Halaman laporan kas, filter kategori, dan cetak langsung.</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/laporan?kategori=Pemasukan') }}">/laporan?kategori=Pemasukan</a></span>
                            <span class="desc">Filter transaksi kategori Pemasukan.</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/laporan?kategori=Pengeluaran') }}">/laporan?kategori=Pengeluaran</a></span>
                            <span class="desc">Filter transaksi kategori Pengeluaran.</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/laporan/pdf?kategori=Semua&mode=stream') }}" target="_blank">/laporan/pdf?kategori=Semua&amp;mode=stream</a></span>
                            <span class="desc">Pratinjau dokumen PDF di tab browser (DomPDF).</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/laporan/pdf?kategori=Semua&mode=download') }}">/laporan/pdf?kategori=Semua&amp;mode=download</a></span>
                            <span class="desc">Unduh file PDF laporan kas.</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/laporan/excel?kategori=Semua') }}">/laporan/excel?kategori=Semua</a></span>
                            <span class="desc">Ekspor laporan kas ke CSV UTF-8 BOM.</span>
                        </li>
                    </ul>
                </div>

                <div class="grup">
                    <h3>Tugas 17: Laporan inventaris dan stok buku E-Perpustakaan</h3>
                    <ul class="rute-list">
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/perpus/laporan') }}">/perpus/laporan</a></span>
                            <span class="desc">Halaman laporan inventaris buku, filter status stok, dan cetak langsung.</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/perpus/laporan?status=Tersedia') }}">/perpus/laporan?status=Tersedia</a></span>
                            <span class="desc">Filter buku dengan stok lebih dari 5.</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/perpus/laporan?status=Menipis') }}">/perpus/laporan?status=Menipis</a></span>
                            <span class="desc">Filter buku dengan stok 1 sampai 5.</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/perpus/laporan?status=Habis') }}">/perpus/laporan?status=Habis</a></span>
                            <span class="desc">Filter buku dengan stok 0.</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/perpus/laporan/pdf?status=Semua&mode=stream') }}" target="_blank">/perpus/laporan/pdf?status=Semua&amp;mode=stream</a></span>
                            <span class="desc">Pratinjau PDF inventaris buku di browser.</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/perpus/laporan/pdf?status=Semua&mode=download') }}">/perpus/laporan/pdf?status=Semua&amp;mode=download</a></span>
                            <span class="desc">Unduh file PDF inventaris buku.</span>
                        </li>
                        <li class="rute-item">
                            <span class="method">GET</span>
                            <span class="path"><a href="{{ url('/perpus/laporan/excel?status=Semua') }}">/perpus/laporan/excel?status=Semua</a></span>
                            <span class="desc">Ekspor inventaris buku ke CSV UTF-8 BOM.</span>
                        </li>
                    </ul>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
