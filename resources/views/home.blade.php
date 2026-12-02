<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Routing Pertemuan 13 sampai 17</title>
    <style>
        body {
            font-family: sans-serif;
            line-height: 1.5;
            color: #222;
            background: #fff;
            max-width: 960px;
            margin: 0 auto;
            padding: 20px;
        }
        h1, h2, h3 {
            margin-top: 24px;
            margin-bottom: 8px;
        }
        h1 {
            margin-top: 0;
            font-size: 24px;
        }
        h2 {
            font-size: 18px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 4px;
        }
        h3 {
            font-size: 15px;
        }
        p {
            margin: 6px 0 12px;
        }
        nav {
            margin: 12px 0 20px;
            padding: 8px 12px;
            background: #f5f5f5;
            border: 1px solid #ddd;
        }
        nav a {
            margin-right: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
            font-size: 14px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 6px 10px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background: #f2f2f2;
        }
        code {
            font-family: monospace;
            background: #f4f4f4;
            padding: 1px 4px;
        }
        .status-auth {
            padding: 8px 12px;
            border: 1px solid #ddd;
            background: #fafafa;
            margin-bottom: 12px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <h1>Daftar routing modul Pemrograman Web 2</h1>
    <p>Halaman indeks routing untuk pembelajaran Laravel dari Pertemuan 13 sampai Pertemuan 17.</p>

    <nav>
        <strong>Lompat ke:</strong>
        <a href="#pertemuan-13">Pertemuan 13</a>
        <a href="#pertemuan-14">Pertemuan 14</a>
        <a href="#pertemuan-15">Pertemuan 15</a>
        <a href="#pertemuan-16">Pertemuan 16</a>
        <a href="#pertemuan-17">Pertemuan 17</a>
    </nav>

    <section id="pertemuan-13">
        <h2>Pertemuan 13: Penggunaan konsep MVC pada Laravel</h2>

        <h3>Materi: Data mahasiswa (MVC)</h3>
        <table>
            <thead>
                <tr>
                    <th>Method</th>
                    <th>Route</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/mahasiswa') }}"><code>/mahasiswa</code></a></td>
                    <td>Daftar mahasiswa dari Model statis (<code>MahasiswaController@index</code>).</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/mahasiswa/2410114001') }}"><code>/mahasiswa/2410114001</code></a></td>
                    <td>Detail mahasiswa berdasarkan NIM (<code>MahasiswaController@detail</code>).</td>
                </tr>
            </tbody>
        </table>

        <h3>Latihan 13.5: Sistem katalog mata kuliah</h3>
        <table>
            <thead>
                <tr>
                    <th>Method</th>
                    <th>Route</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/matakuliah') }}"><code>/matakuliah</code></a></td>
                    <td>Tabel katalog mata kuliah dan akumulasi total SKS.</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/matakuliah/IF201') }}"><code>/matakuliah/IF201</code></a></td>
                    <td>Detail silabus mata kuliah IF201.</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/matakuliah/IF305') }}"><code>/matakuliah/IF305</code></a></td>
                    <td>Detail silabus mata kuliah IF305.</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/matakuliah/IF999') }}"><code>/matakuliah/IF999</code></a></td>
                    <td>Uji kode tidak ditemukan (HTTP 404).</td>
                </tr>
            </tbody>
        </table>

        <h3>Tugas 13.6: Direktori dan inventaris laboratorium</h3>
        <table>
            <thead>
                <tr>
                    <th>Method</th>
                    <th>Route</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/laboratorium') }}"><code>/laboratorium</code></a></td>
                    <td>Daftar semua laboratorium dan total kapasitas PC.</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/laboratorium/status/Tersedia') }}"><code>/laboratorium/status/Tersedia</code></a></td>
                    <td>Filter laboratorium dengan status Tersedia.</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/laboratorium/status/Maintenance') }}"><code>/laboratorium/status/Maintenance</code></a></td>
                    <td>Filter laboratorium dengan status Sedang Maintenance.</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/laboratorium/detail/LAB-01') }}"><code>/laboratorium/detail/LAB-01</code></a></td>
                    <td>Detail spesifikasi dan fasilitas LAB-01.</td>
                </tr>
            </tbody>
        </table>
    </section>

    <section id="pertemuan-14">
        <h2>Pertemuan 14: Autentikasi dan otorisasi pada aplikasi web</h2>

        <div class="status-auth">
            @auth
                Status sesi saat ini: login sebagai <strong>{{ Auth::user()->name }}</strong>
                (<code>{{ Auth::user()->email }}</code>, role: <code>{{ Auth::user()->role }}</code>).
            @else
                Status sesi saat ini: belum login.
            @endauth
        </div>

        <h3>Latihan 14: Portal akademik multi-role</h3>
        <table>
            <thead>
                <tr>
                    <th>Method</th>
                    <th>Route</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>GET</code>, <code>POST</code></td>
                    <td><a href="{{ url('/register') }}"><code>/register</code></a></td>
                    <td>Registrasi akun baru (role <code>admin</code> atau <code>mahasiswa</code>).</td>
                </tr>
                <tr>
                    <td><code>GET</code>, <code>POST</code></td>
                    <td><a href="{{ url('/login') }}"><code>/login</code></a></td>
                    <td>Login portal akademik (route name: <code>login</code>).</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/dashboard') }}"><code>/dashboard</code></a></td>
                    <td>Dashboard profil pengguna aktif (wajib login, middleware <code>auth</code>).</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/panel-admin') }}"><code>/panel-admin</code></a></td>
                    <td>Halaman khusus role <code>admin</code> (role lain mendapat HTTP 403).</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/krs-mahasiswa') }}"><code>/krs-mahasiswa</code></a></td>
                    <td>Halaman khusus role <code>mahasiswa</code> (role lain mendapat HTTP 403).</td>
                </tr>
                <tr>
                    <td><code>POST</code></td>
                    <td><code>/logout</code></td>
                    <td>Keluar dari sesi login (dikirim lewat tombol Logout di <code>/dashboard</code>).</td>
                </tr>
            </tbody>
        </table>

        <h3>Tugas 14: Portal E-Perpustakaan kampus</h3>
        <table>
            <thead>
                <tr>
                    <th>Method</th>
                    <th>Route</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>GET</code>, <code>POST</code></td>
                    <td><a href="{{ url('/perpus/register') }}"><code>/perpus/register</code></a></td>
                    <td>Registrasi akun perpustakaan (role <code>pustakawan</code> atau <code>anggota</code>).</td>
                </tr>
                <tr>
                    <td><code>GET</code>, <code>POST</code></td>
                    <td><a href="{{ url('/perpus/login') }}"><code>/perpus/login</code></a></td>
                    <td>Login portal E-Perpustakaan.</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/perpus/dashboard') }}"><code>/perpus/dashboard</code></a></td>
                    <td>Dashboard perpustakaan (wajib login, middleware <code>auth</code>).</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/perpus/kelola-buku') }}"><code>/perpus/kelola-buku</code></a></td>
                    <td>Halaman khusus role <code>pustakawan</code> (role lain mendapat HTTP 403).</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/perpus/pinjam-buku') }}"><code>/perpus/pinjam-buku</code></a></td>
                    <td>Halaman khusus role <code>anggota</code> (role lain mendapat HTTP 403).</td>
                </tr>
                <tr>
                    <td><code>POST</code></td>
                    <td><code>/perpus/logout</code></td>
                    <td>Keluar dari sesi perpustakaan (dikirim lewat tombol Logout di <code>/perpus/dashboard</code>).</td>
                </tr>
            </tbody>
        </table>
    </section>

    <section id="pertemuan-15">
        <h2>Pertemuan 15: RESTful API pada aplikasi web</h2>

        <h3>Latihan 15: RESTful API data mahasiswa dan portal web konsumen</h3>
        <table>
            <thead>
                <tr>
                    <th>Method</th>
                    <th>Route</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/client-mahasiswa') }}"><code>/client-mahasiswa</code></a></td>
                    <td>Halaman Web Client konsumen API mahasiswa (Fetch API).</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/api/mahasiswa') }}"><code>/api/mahasiswa</code></a></td>
                    <td>Ambil semua data mahasiswa dalam format JSON (HTTP 200).</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/api/mahasiswa/1') }}"><code>/api/mahasiswa/1</code></a></td>
                    <td>Ambil detail 1 mahasiswa berdasarkan ID (HTTP 200 atau 404).</td>
                </tr>
                <tr>
                    <td><code>POST</code></td>
                    <td><code>/api/mahasiswa</code></td>
                    <td>Tambah data mahasiswa baru via Fetch API atau Postman (HTTP 201 atau 422).</td>
                </tr>
                <tr>
                    <td><code>PUT</code>, <code>PATCH</code></td>
                    <td><code>/api/mahasiswa/{id}</code></td>
                    <td>Perbarui data mahasiswa berdasarkan ID (HTTP 200, 404, atau 422).</td>
                </tr>
                <tr>
                    <td><code>DELETE</code></td>
                    <td><code>/api/mahasiswa/{id}</code></td>
                    <td>Hapus data mahasiswa berdasarkan ID (HTTP 200 atau 404).</td>
                </tr>
            </tbody>
        </table>

        <h3>Tugas 15: RESTful API katalog buku E-Perpustakaan</h3>
        <table>
            <thead>
                <tr>
                    <th>Method</th>
                    <th>Route</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/perpus/katalog-api') }}"><code>/perpus/katalog-api</code></a></td>
                    <td>Halaman Web Client katalog buku perpustakaan (Fetch API).</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/api/buku') }}"><code>/api/buku</code></a></td>
                    <td>Ambil semua koleksi buku dalam format JSON (HTTP 200).</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/api/buku/1') }}"><code>/api/buku/1</code></a></td>
                    <td>Ambil detail 1 buku berdasarkan ID (HTTP 200 atau 404).</td>
                </tr>
                <tr>
                    <td><code>POST</code></td>
                    <td><code>/api/buku</code></td>
                    <td>Tambah data buku baru via Fetch API atau Postman (HTTP 201 atau 422).</td>
                </tr>
                <tr>
                    <td><code>PUT</code>, <code>PATCH</code></td>
                    <td><code>/api/buku/{id}</code></td>
                    <td>Perbarui data buku berdasarkan ID (HTTP 200, 404, atau 422).</td>
                </tr>
                <tr>
                    <td><code>DELETE</code></td>
                    <td><code>/api/buku/{id}</code></td>
                    <td>Hapus data buku berdasarkan ID (HTTP 200 atau 404).</td>
                </tr>
            </tbody>
        </table>
    </section>

    <section id="pertemuan-16">
        <h2>Pertemuan 16: Teknik pengujian dan debugging pada aplikasi web</h2>

        <h3>Latihan 16.4: Kalkulator IP mahasiswa (error handling dan debugging)</h3>
        <table>
            <thead>
                <tr>
                    <th>Method</th>
                    <th>Route</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/uji-nilai') }}"><code>/uji-nilai</code></a></td>
                    <td>Panel simulasi error handling dan debugging daftar mahasiswa.</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/uji-nilai/hitung/2310114017976') }}"><code>/uji-nilai/hitung/2310114017976</code></a></td>
                    <td>Uji skenario normal: menghitung IP semester dan kuota SKS.</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/uji-nilai/hitung/2410114003') }}"><code>/uji-nilai/hitung/2410114003</code></a></td>
                    <td>Uji blok <code>try-catch</code> dan <code>Log::error()</code> saat total SKS bernilai 0.</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/uji-nilai/hitung/2310114017976?debug=1') }}"><code>/uji-nilai/hitung/2310114017976?debug=1</code></a></td>
                    <td>Uji debugging dengan inspeksi variabel <code>dd()</code>.</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/uji-nilai/hitung/99999999') }}"><code>/uji-nilai/hitung/99999999</code></a></td>
                    <td>Uji halaman error 404 kustom (<code>resources/views/errors/404.blade.php</code>).</td>
                </tr>
            </tbody>
        </table>

        <p><strong>Tugas 16 (Automated testing):</strong> jalankan <code>php artisan test</code> di terminal untuk menjalankan seluruh skenario uji di direktori <code>tests/Feature</code>.</p>
    </section>

    <section id="pertemuan-17">
        <h2>Pertemuan 17: Membuat laporan pada aplikasi web</h2>

        <h3>Latihan 17: Laporan kas dan transaksi himpunan mahasiswa</h3>
        <table>
            <thead>
                <tr>
                    <th>Method</th>
                    <th>Route</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/laporan') }}"><code>/laporan</code></a></td>
                    <td>Halaman laporan kas dengan filter kategori dan tombol Cetak Langsung.</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/laporan?kategori=Pemasukan') }}"><code>/laporan?kategori=Pemasukan</code></a></td>
                    <td>Filter laporan kas khusus kategori Pemasukan.</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/laporan?kategori=Pengeluaran') }}"><code>/laporan?kategori=Pengeluaran</code></a></td>
                    <td>Filter laporan kas khusus kategori Pengeluaran.</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/laporan/pdf?kategori=Semua&mode=stream') }}" target="_blank"><code>/laporan/pdf?kategori=Semua&amp;mode=stream</code></a></td>
                    <td>Pratinjau dokumen PDF resmi di tab browser (DomPDF).</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/laporan/pdf?kategori=Semua&mode=download') }}"><code>/laporan/pdf?kategori=Semua&amp;mode=download</code></a></td>
                    <td>Unduh dokumen PDF laporan kas.</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/laporan/excel?kategori=Semua') }}"><code>/laporan/excel?kategori=Semua</code></a></td>
                    <td>Ekspor data kas ke CSV UTF-8 BOM berpemisah titik koma.</td>
                </tr>
            </tbody>
        </table>

        <h3>Tugas 17: Laporan inventaris dan stok buku E-Perpustakaan</h3>
        <table>
            <thead>
                <tr>
                    <th>Method</th>
                    <th>Route</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/perpus/laporan') }}"><code>/perpus/laporan</code></a></td>
                    <td>Halaman laporan inventaris buku dengan filter status stok dan Cetak Langsung.</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/perpus/laporan?status=Tersedia') }}"><code>/perpus/laporan?status=Tersedia</code></a></td>
                    <td>Filter buku dengan stok tersedia (lebih dari 5).</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/perpus/laporan?status=Menipis') }}"><code>/perpus/laporan?status=Menipis</code></a></td>
                    <td>Filter buku dengan stok menipis (1 sampai 5).</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/perpus/laporan?status=Habis') }}"><code>/perpus/laporan?status=Habis</code></a></td>
                    <td>Filter buku dengan stok habis (0).</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/perpus/laporan/pdf?status=Semua&mode=stream') }}" target="_blank"><code>/perpus/laporan/pdf?status=Semua&amp;mode=stream</code></a></td>
                    <td>Pratinjau dokumen PDF inventaris buku di browser.</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/perpus/laporan/pdf?status=Semua&mode=download') }}"><code>/perpus/laporan/pdf?status=Semua&amp;mode=download</code></a></td>
                    <td>Unduh dokumen PDF inventaris buku.</td>
                </tr>
                <tr>
                    <td><code>GET</code></td>
                    <td><a href="{{ url('/perpus/laporan/excel?status=Semua') }}"><code>/perpus/laporan/excel?status=Semua</code></a></td>
                    <td>Ekspor inventaris buku ke CSV UTF-8 BOM.</td>
                </tr>
            </tbody>
        </table>
    </section>
</body>
</html>
