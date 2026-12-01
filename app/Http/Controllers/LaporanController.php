<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    private const KATEGORI_VALID = ['Semua', 'Pemasukan', 'Pengeluaran'];

    /**
     * Menormalkan filter kategori agar hanya menerima nilai yang diizinkan.
     */
    private function normalisasiKategori(?string $kategori): string
    {
        return in_array($kategori, self::KATEGORI_VALID, true) ? $kategori : 'Semua';
    }

    /**
     * Mengambil data simulasi transaksi kas himpunan mahasiswa dan menyaringnya berdasarkan kategori.
     *
     * @return array<int, array{kode: string, tanggal: string, keterangan: string, kategori: string, nominal: int}>
     */
    private function ambilDataTransaksi(string $kategori): array
    {
        $semuaData = [
            [
                'kode' => 'TRX-001',
                'tanggal' => '2026-11-01',
                'keterangan' => 'Iuran Kas Anggota Bulan November',
                'kategori' => 'Pemasukan',
                'nominal' => 1500000,
            ],
            [
                'kode' => 'TRX-002',
                'tanggal' => '2026-11-05',
                'keterangan' => 'Pembelian Spanduk & ATK Workshop Laravel',
                'kategori' => 'Pengeluaran',
                'nominal' => 450000,
            ],
            [
                'kode' => 'TRX-003',
                'tanggal' => '2026-11-10',
                'keterangan' => 'Dana Sponsorship Seminar Nasional IT',
                'kategori' => 'Pemasukan',
                'nominal' => 3000000,
            ],
            [
                'kode' => 'TRX-004',
                'tanggal' => '2026-11-14',
                'keterangan' => 'Konsumsi Pemateri dan Panitia Workshop',
                'kategori' => 'Pengeluaran',
                'nominal' => 850000,
            ],
            [
                'kode' => 'TRX-005',
                'tanggal' => '2026-11-18',
                'keterangan' => 'Sewa Peralatan Sound System & Dokumentasi',
                'kategori' => 'Pengeluaran',
                'nominal' => 600000,
            ],
        ];

        if ($kategori === 'Semua') {
            return $semuaData;
        }

        return array_values(array_filter(
            $semuaData,
            fn (array $item): bool => $item['kategori'] === $kategori
        ));
    }

    /**
     * Menghitung rekapitulasi total pemasukan, total pengeluaran, dan saldo akhir.
     *
     * @param  array<int, array{kode: string, tanggal: string, keterangan: string, kategori: string, nominal: int}>  $transaksi
     * @return array{total_masuk: int, total_keluar: int, saldo_akhir: int}
     */
    private function hitungRekap(array $transaksi): array
    {
        $totalMasuk = 0;
        $totalKeluar = 0;

        foreach ($transaksi as $item) {
            if ($item['kategori'] === 'Pemasukan') {
                $totalMasuk += $item['nominal'];
            } else {
                $totalKeluar += $item['nominal'];
            }
        }

        return [
            'total_masuk' => $totalMasuk,
            'total_keluar' => $totalKeluar,
            'saldo_akhir' => $totalMasuk - $totalKeluar,
        ];
    }

    /**
     * Menampilkan halaman web laporan kas himpunan mahasiswa beserta filter dan ringkasan.
     */
    public function index(Request $request)
    {
        $kategori = $this->normalisasiKategori($request->query('kategori'));
        $transaksi = $this->ambilDataTransaksi($kategori);
        $rekap = $this->hitungRekap($transaksi);

        return view('laporan_index', [
            'transaksi' => $transaksi,
            'kategori' => $kategori,
            'rekap' => $rekap,
        ]);
    }

    /**
     * Mengekspor laporan kas ke dokumen PDF (stream inline atau download attachment).
     */
    public function exportPdf(Request $request)
    {
        $kategori = $this->normalisasiKategori($request->query('kategori'));
        $transaksi = $this->ambilDataTransaksi($kategori);
        $rekap = $this->hitungRekap($transaksi);
        $tanggalCetak = date('d-m-Y');

        $pdf = Pdf::loadView('laporan_pdf', [
            'transaksi' => $transaksi,
            'kategori' => $kategori,
            'rekap' => $rekap,
            'tanggal_cetak' => $tanggalCetak,
        ])->setPaper('a4', 'portrait');

        $namaFile = 'Laporan-Kas-' . $kategori . '-' . date('Ymd') . '.pdf';

        if ($request->query('mode') === 'stream') {
            return $pdf->stream($namaFile);
        }

        return $pdf->download($namaFile);
    }

    /**
     * Mengekspor laporan kas ke format CSV ber-UTF-8 BOM dengan pemisah titik koma (;).
     */
    public function exportExcel(Request $request)
    {
        $kategori = $this->normalisasiKategori($request->query('kategori'));
        $transaksi = $this->ambilDataTransaksi($kategori);
        $rekap = $this->hitungRekap($transaksi);
        $namaFile = 'Laporan-Kas-' . $kategori . '-' . date('Ymd') . '.csv';

        return response()->streamDownload(function () use ($transaksi, $rekap): void {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM agar Microsoft Excel regional Indonesia membaca karakter dengan benar
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['No', 'Kode Transaksi', 'Tanggal', 'Keterangan', 'Kategori', 'Nominal (Rp)'], ';');

            foreach ($transaksi as $index => $item) {
                fputcsv($handle, [
                    $index + 1,
                    $item['kode'],
                    $item['tanggal'],
                    $item['keterangan'],
                    $item['kategori'],
                    $item['nominal'],
                ], ';');
            }

            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', '', '', 'TOTAL PEMASUKAN', $rekap['total_masuk']], ';');
            fputcsv($handle, ['', '', '', '', 'TOTAL PENGELUARAN', $rekap['total_keluar']], ';');
            fputcsv($handle, ['', '', '', '', 'SALDO AKHIR', $rekap['saldo_akhir']], ';');

            fclose($handle);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
