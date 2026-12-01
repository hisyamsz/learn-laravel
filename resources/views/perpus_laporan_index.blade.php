<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Inventaris &amp; Stok Koleksi Buku E-Perpustakaan</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 30px 20px;
            color: #2c3e50;
        }
        .container {
            max-width: 1020px;
            margin: 0 auto;
            background: #ffffff;
            padding: 28px;
            border-radius: 10px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 12px;
            border-bottom: 2px solid #2980b9;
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
        .btn-back {
            display: inline-block;
            padding: 8px 14px;
            background-color: #34495e;
            color: #ffffff;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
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
        .badge-tersedia { background-color: #27ae60; }
        .badge-menipis { background-color: #f39c12; }
        .badge-habis { background-color: #e74c3c; }
        .summary-box {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
            gap: 12px;
            margin-top: 10px;
        }
        .summary-card {
            background: #f8f9fa;
            border: 1px solid #e1e5eb;
            border-left: 4px solid #2c3e50;
            border-radius: 6px;
            padding: 12px 14px;
        }
        .summary-card.tersedia { border-left-color: #27ae60; }
        .summary-card.menipis { border-left-color: #f39c12; }
        .summary-card.habis { border-left-color: #e74c3c; }
        .summary-card.stok { border-left-color: #2980b9; }
        .summary-label {
            font-size: 11px;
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
                margin: 0;
            }
            .container {
                box-shadow: none;
                padding: 0;
                max-width: 100%;
                margin: 0;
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
        <div>
            <h1>Laporan Inventaris &amp; Stok Koleksi Buku (Status: {{ $status }})</h1>
            <p>Perpustakaan Digital Universitas &mdash; Gedung Rektorat Lantai 2</p>
        </div>
        <a href="{{ url('/perpus/katalog-api') }}" class="btn-back no-print">Kelola Katalog API</a>
    </div>

    <div class="toolbar no-print">
        <form method="GET" action="{{ url('/perpus/laporan') }}" class="filter-form">
            <label for="status">Filter Status Stok:</label>
            <select name="status" id="status">
                <option value="Semua" {{ $status === 'Semua' ? 'selected' : '' }}>Semua</option>
                <option value="Tersedia" {{ $status === 'Tersedia' ? 'selected' : '' }}>Tersedia (&gt; 5)</option>
                <option value="Menipis" {{ $status === 'Menipis' ? 'selected' : '' }}>Menipis (1 - 5)</option>
                <option value="Habis" {{ $status === 'Habis' ? 'selected' : '' }}>Habis (0)</option>
            </select>
            <button type="submit" class="btn btn-filter">Terapkan Filter</button>
        </form>

        <div class="actions">
            <a href="{{ url('/perpus/laporan/pdf?status=' . urlencode($status) . '&mode=stream') }}" target="_blank" class="btn btn-preview">Preview PDF</a>
            <a href="{{ url('/perpus/laporan/pdf?status=' . urlencode($status) . '&mode=download') }}" class="btn btn-pdf">Download PDF</a>
            <a href="{{ url('/perpus/laporan/excel?status=' . urlencode($status)) }}" class="btn btn-excel">Export Excel (CSV)</a>
            <button type="button" onclick="window.print()" class="btn btn-print">Cetak Langsung</button>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 50px;">No</th>
                <th style="width: 110px;">Kode Buku</th>
                <th>Judul Buku</th>
                <th style="width: 200px;">Penulis</th>
                <th class="text-center" style="width: 80px;">Stok</th>
                <th class="text-center" style="width: 120px;">Status Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftarBuku as $index => $buku)
                @php
                    $statusStok = $buku->status_stok;
                    $badgeClass = match ($statusStok) {
                        'Tersedia' => 'badge-tersedia',
                        'Menipis' => 'badge-menipis',
                        default => 'badge-habis',
                    };
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $buku->kode_buku }}</td>
                    <td>{{ $buku->judul_buku }}</td>
                    <td>{{ $buku->penulis }}</td>
                    <td class="text-center">{{ $buku->stok }}</td>
                    <td class="text-center">
                        <span class="badge {{ $badgeClass }}">{{ $statusStok }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data buku yang sesuai dengan filter status "{{ $status }}".</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary-box">
        <div class="summary-card">
            <div class="summary-label">Total Judul Buku</div>
            <div class="summary-value">{{ $rekap['total_judul'] }}</div>
        </div>
        <div class="summary-card stok">
            <div class="summary-label">Total Eksemplar Stok</div>
            <div class="summary-value">{{ $rekap['total_stok'] }}</div>
        </div>
        <div class="summary-card tersedia">
            <div class="summary-label">Tersedia (&gt; 5)</div>
            <div class="summary-value">{{ $rekap['jumlah_tersedia'] }}</div>
        </div>
        <div class="summary-card menipis">
            <div class="summary-label">Menipis (1-5)</div>
            <div class="summary-value">{{ $rekap['jumlah_menipis'] }}</div>
        </div>
        <div class="summary-card habis">
            <div class="summary-label">Habis (0)</div>
            <div class="summary-value">{{ $rekap['jumlah_habis'] }}</div>
        </div>
    </div>
</div>
</body>
</html>
