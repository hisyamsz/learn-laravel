<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kas Himpunan Mahasiswa</title>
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
        .saldo-row td {
            background-color: #e8eef5;
            font-weight: bold;
            font-size: 11px;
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
        <h1>Himpunan Mahasiswa Teknik Informatika</h1>
        <h2>Laporan Rekapitulasi Keuangan &amp; Transaksi Kas</h2>
        <p>Jl. Pendidikan Raya No. 10, Gedung Fakultas Ilmu Komputer | Email: himatif@kampus.ac.id</p>
    </div>

    <table class="meta-table">
        <tr>
            <td style="width: 18%;"><strong>Kategori Filter</strong></td>
            <td style="width: 32%;">: {{ $kategori }}</td>
            <td style="width: 18%;"><strong>Tanggal Cetak</strong></td>
            <td style="width: 32%;">: {{ $tanggal_cetak }}</td>
        </tr>
        <tr>
            <td><strong>Jumlah Data</strong></td>
            <td>: {{ count($transaksi) }} transaksi</td>
            <td><strong>Status Dokumen</strong></td>
            <td>: Resmi / Siap Arsip</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 35px;">No</th>
                <th style="width: 90px;">Kode</th>
                <th style="width: 85px;">Tanggal</th>
                <th>Keterangan</th>
                <th style="width: 85px;">Kategori</th>
                <th style="width: 115px;">Nominal (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksi as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $item['kode'] }}</td>
                    <td class="text-center">{{ $item['tanggal'] }}</td>
                    <td>{{ $item['keterangan'] }}</td>
                    <td class="text-center">{{ $item['kategori'] }}</td>
                    <td class="text-right">Rp {{ number_format($item['nominal'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data transaksi pada kategori ini.</td>
                </tr>
            @endforelse
            <tr class="rekap-row">
                <td colspan="5" class="text-right">Total Pemasukan</td>
                <td class="text-right">Rp {{ number_format($rekap['total_masuk'], 0, ',', '.') }}</td>
            </tr>
            <tr class="rekap-row">
                <td colspan="5" class="text-right">Total Pengeluaran</td>
                <td class="text-right">Rp {{ number_format($rekap['total_keluar'], 0, ',', '.') }}</td>
            </tr>
            <tr class="saldo-row">
                <td colspan="5" class="text-right">SALDO AKHIR KAS</td>
                <td class="text-right">Rp {{ number_format($rekap['saldo_akhir'], 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <table class="ttd-table">
        <tr>
            <td>
                Mengetahui,<br>
                Ketua Himpunan
                <div class="ttd-space"></div>
                <strong>( _________________________ )</strong>
            </td>
            <td>
                Tangerang Selatan, {{ $tanggal_cetak }}<br>
                Bendahara Umum
                <div class="ttd-space"></div>
                <strong>( _________________________ )</strong>
            </td>
        </tr>
    </table>
</body>
</html>
