<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kas &amp; Transaksi Himpunan Mahasiswa</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 30px 20px;
            color: #2c3e50;
        }
        .container {
            max-width: 980px;
            margin: 0 auto;
            background: #ffffff;
            padding: 28px;
            border-radius: 10px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        }
        .header {
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 14px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0 0 6px;
            font-size: 22px;
            color: #1a252f;
        }
        .header p {
            margin: 0;
            font-size: 14px;
            color: #5d6d7e;
        }
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            background: #f8f9fa;
            border: 1px solid #e1e5eb;
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .filter-form {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .filter-form label {
            font-size: 14px;
            font-weight: 600;
        }
        .filter-form select {
            padding: 8px 12px;
            border: 1px solid #ced4da;
            border-radius: 6px;
            font-size: 14px;
            background: #ffffff;
        }
        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .btn {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            color: #ffffff;
        }
        .btn-filter { background-color: #2c3e50; }
        .btn-preview { background-color: #2980b9; }
        .btn-pdf { background-color: #c0392b; }
        .btn-excel { background-color: #27ae60; }
        .btn-print { background-color: #7f8c8d; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #dee2e6;
            padding: 10px 12px;
            font-size: 14px;
            text-align: left;
        }
        th {
            background-color: #2c3e50;
            color: #ffffff;
        }
        tr:nth-child(even) td {
            background-color: #f8f9fa;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            color: #ffffff;
        }
        .badge-masuk { background-color: #27ae60; }
        .badge-keluar { background-color: #e74c3c; }
        .summary-box {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
            margin-top: 10px;
        }
        .summary-card {
            background: #f8f9fa;
            border: 1px solid #e1e5eb;
            border-left: 4px solid #2c3e50;
            border-radius: 6px;
            padding: 14px 16px;
        }
        .summary-card.masuk { border-left-color: #27ae60; }
        .summary-card.keluar { border-left-color: #e74c3c; }
        .summary-card.saldo { border-left-color: #2980b9; }
        .summary-label {
            font-size: 12px;
            text-transform: uppercase;
            color: #6c757d;
            margin-bottom: 4px;
        }
        .summary-value {
            font-size: 18px;
            font-weight: 700;
            color: #1a252f;
        }
        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .container {
                box-shadow: none;
                padding: 0;
                max-width: 100%;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Laporan Kas &amp; Transaksi Himpunan Mahasiswa (Kategori: {{ $kategori }})</h1>
        <p>Himpunan Mahasiswa Teknik Informatika &mdash; Rekapitulasi Keuangan Organisasi</p>
    </div>

    <div class="toolbar no-print">
        <form method="GET" action="{{ url('/laporan') }}" class="filter-form">
            <label for="kategori">Filter Kategori:</label>
            <select name="kategori" id="kategori">
                <option value="Semua" {{ $kategori === 'Semua' ? 'selected' : '' }}>Semua</option>
                <option value="Pemasukan" {{ $kategori === 'Pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                <option value="Pengeluaran" {{ $kategori === 'Pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
            </select>
            <button type="submit" class="btn btn-filter">Terapkan Filter</button>
        </form>

        <div class="actions">
            <a href="{{ url('/laporan/pdf?kategori=' . urlencode($kategori) . '&mode=stream') }}" target="_blank" class="btn btn-preview">Preview PDF</a>
            <a href="{{ url('/laporan/pdf?kategori=' . urlencode($kategori) . '&mode=download') }}" class="btn btn-pdf">Download PDF</a>
            <a href="{{ url('/laporan/excel?kategori=' . urlencode($kategori)) }}" class="btn btn-excel">Export Excel (CSV)</a>
            <button type="button" onclick="window.print()" class="btn btn-print">Cetak Langsung</button>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 50px;">No</th>
                <th style="width: 120px;">Kode Transaksi</th>
                <th style="width: 110px;">Tanggal</th>
                <th>Keterangan</th>
                <th class="text-center" style="width: 120px;">Kategori</th>
                <th class="text-right" style="width: 150px;">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksi as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item['kode'] }}</td>
                    <td>{{ $item['tanggal'] }}</td>
                    <td>{{ $item['keterangan'] }}</td>
                    <td class="text-center">
                        @if ($item['kategori'] === 'Pemasukan')
                            <span class="badge badge-masuk">Pemasukan</span>
                        @else
                            <span class="badge badge-keluar">Pengeluaran</span>
                        @endif
                    </td>
                    <td class="text-right">Rp {{ number_format($item['nominal'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data transaksi untuk kategori ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary-box">
        <div class="summary-card masuk">
            <div class="summary-label">Total Pemasukan</div>
            <div class="summary-value">Rp {{ number_format($rekap['total_masuk'], 0, ',', '.') }}</div>
        </div>
        <div class="summary-card keluar">
            <div class="summary-label">Total Pengeluaran</div>
            <div class="summary-value">Rp {{ number_format($rekap['total_keluar'], 0, ',', '.') }}</div>
        </div>
        <div class="summary-card saldo">
            <div class="summary-label">Saldo Akhir Kas</div>
            <div class="summary-value">Rp {{ number_format($rekap['saldo_akhir'], 0, ',', '.') }}</div>
        </div>
    </div>
</div>
</body>
</html>
