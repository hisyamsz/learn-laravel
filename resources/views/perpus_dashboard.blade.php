<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard E-Perpustakaan Kampus</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            padding: 40px 20px;
            margin: 0;
            color: #333;
        }
        .box {
            max-width: 680px;
            margin: auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        h2 {
            margin-top: 0;
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }
        .user-info {
            background-color: #f8f9fa;
            border-left: 4px solid #3498db;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 25px;
            line-height: 1.8;
        }
        .badge {
            padding: 4px 12px;
            border-radius: 12px;
            color: white;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            display: inline-block;
        }
        .bg-pustakawan { background-color: #2980b9; }
        .bg-anggota { background-color: #27ae60; }
        .bg-default { background-color: #7f8c8d; }
        .menu-section {
            margin-top: 20px;
            padding: 20px;
            background: #ffffff;
            border: 1px solid #e9ecef;
            border-radius: 8px;
        }
        .menu-title {
            margin-top: 0;
            margin-bottom: 15px;
            color: #2c3e50;
            font-size: 16px;
        }
        .nav-links {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
        .btn-nav {
            padding: 10px 16px;
            background-color: #2c3e50;
            color: #ffffff;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            transition: background 0.2s;
        }
        .btn-nav:hover {
            background-color: #1a252f;
        }
        .btn-logout {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
            margin-top: 25px;
            transition: background 0.2s;
        }
        .btn-logout:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>
<div class="box">
    <h2>Portal E-Perpustakaan</h2>

    <div class="user-info">
        <div>Nama Pengguna: <b>{{ Auth::user()->name }}</b></div>
        <div>Alamat Email: <b>{{ Auth::user()->email }}</b></div>
        <div>
            Status Role:
            @if (Auth::user()->role === 'pustakawan')
                <span class="badge bg-pustakawan">Pustakawan</span>
            @elseif (Auth::user()->role === 'anggota')
                <span class="badge bg-anggota">Anggota</span>
            @else
                <span class="badge bg-default">{{ strtoupper(Auth::user()->role) }}</span>
            @endif
        </div>
    </div>

    <div class="menu-section">
        <h4 class="menu-title">Navigasi Hak Akses Layanan Perpustakaan:</h4>
        <div class="nav-links">
            <a href="{{ url('/perpus/kelola-buku') }}" class="btn-nav">Kelola Koleksi Buku (Khusus Pustakawan)</a>
            <a href="{{ url('/perpus/pinjam-buku') }}" class="btn-nav">Peminjaman Buku (Khusus Anggota)</a>
            <a href="{{ url('/perpus/katalog-api') }}" class="btn-nav">Katalog Buku API (Pertemuan 15)</a>
            <a href="{{ url('/perpus/laporan') }}" class="btn-nav">Laporan Inventaris Buku (Pertemuan 17)</a>
        </div>
    </div>

    <form method="POST" action="{{ url('/perpus/logout') }}">
        @csrf
        <button type="submit" class="btn-logout">Keluar (Logout)</button>
    </form>
</div>
</body>
</html>
