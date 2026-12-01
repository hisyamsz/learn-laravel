<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Inventaris Buku E-Perpustakaan</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #222222;
            margin: 0;
            padding: 10px 18px;
        }
        .kop-surat {
            text-align: center;
            border-bottom: 3px double #1a252f;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .kop-surat h1 {
            margin: 0 0 4px;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .kop-surat h2 {
            margin: 0 0 4px;
            font-size: 13px;
            font-weight: bold;
        }
        .kop-surat p {
            margin: 0;
            font-size: 10px;
            color: #444444;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .meta-table td {
            padding: 4px 6px;
            font-size: 10.5px;
            border: none;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 22px;
        }
        .data-table th,
        .data-table td {
            border: 1px solid #444444;
            padding: 6px 8px;
            font-size: 10.5px;
        }
        .data-table th {
            background-color: #2c3e50;
            color: #ffffff;
            text-align: center;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .rekap-row td {
            background-color: #f4f6f9;
            font-weight: bold;
        }
        .ttd-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 28px;
        }
        .ttd-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            border: none;
            font-size: 11px;
        }
        .ttd-space {
            height: 55px;
        }
    </style>
</head>
<body>
    <div class="kop-surat">
        <h1>Perpustakaan Digital Universitas</h1>
        <h2>Laporan Rekapitulasi Inventaris &amp; Stok Koleksi Buku</h2>
        <p>Gedung Rektorat Lantai 2 | Portal E-Perpustakaan Kampus</p>
    </div>

    <table class="meta-table">
        <tr>
            <td style="width: 20%;"><strong>Filter Status Stok</strong></td>
            <td style="width: 30%;">: {{ $status }}</td>
            <td style="width: 18%;"><strong>Tanggal Cetak</strong></td>
            <td style="width: 32%;">: {{ $tanggal_cetak }}</td>
        </tr>
        <tr>
            <td><strong>Jumlah Judul Buku</strong></td>
            <td>: {{ $rekap['total_judul'] }} judul</td>
            <td><strong>Status Dokumen</strong></td>
            <td>: Resmi / Siap Arsip</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 35px;">No</th>
                <th style="width: 85px;">Kode Buku</th>
                <th>Judul Buku</th>
                <th style="width: 130px;">Penulis</th>
                <th style="width: 55px;">Stok</th>
                <th style="width: 85px;">Status Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftarBuku as $index => $buku)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $buku->kode_buku }}</td>
                    <td>{{ $buku->judul_buku }}</td>
                    <td>{{ $buku->penulis }}</td>
                    <td class="text-center">{{ $buku->stok }}</td>
                    <td class="text-center">{{ $buku->status_stok }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data buku pada status stok ini.</td>
                </tr>
            @endforelse
            <tr class="rekap-row">
                <td colspan="4" class="text-right">Total Judul Buku</td>
                <td colspan="2" class="text-center">{{ $rekap['total_judul'] }} judul</td>
            </tr>
            <tr class="rekap-row">
                <td colspan="4" class="text-right">Total Eksemplar Stok</td>
                <td colspan="2" class="text-center">{{ $rekap['total_stok'] }} eksemplar</td>
            </tr>
            <tr class="rekap-row">
                <td colspan="4" class="text-right">Rincian Status (Tersedia / Menipis / Habis)</td>
                <td colspan="2" class="text-center">
                    {{ $rekap['jumlah_tersedia'] }} / {{ $rekap['jumlah_menipis'] }} / {{ $rekap['jumlah_habis'] }}
                </td>
            </tr>
        </tbody>
    </table>

    <table class="ttd-table">
        <tr>
            <td>
                Mengetahui,<br>
                Kepala Perpustakaan
                <div class="ttd-space"></div>
                <strong>( _________________________ )</strong>
            </td>
            <td>
                Tangerang Selatan, {{ $tanggal_cetak }}<br>
                Pustakawan
                <div class="ttd-space"></div>
                <strong>( _________________________ )</strong>
            </td>
        </tr>
    </table>
</body>
</html>
