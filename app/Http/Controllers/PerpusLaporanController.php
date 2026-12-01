<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class PerpusLaporanController extends Controller
{
    private const STATUS_VALID = ['Semua', 'Tersedia', 'Menipis', 'Habis'];

    /**
     * Menormalkan parameter query status stok agar hanya menerima nilai yang diizinkan.
     */
    private function normalisasiStatus(?string $status): string
    {
        return in_array($status, self::STATUS_VALID, true) ? $status : 'Semua';
    }

    /**
     * Mengklasifikasikan status ketersediaan stok buku.
     */
    private function klasifikasiStok(int $stok): string
    {
        if ($stok > 5) {
            return 'Tersedia';
        }

        if ($stok >= 1) {
            return 'Menipis';
        }

        return 'Habis';
    }

    /**
     * Mengambil koleksi buku dari database sesuai filter status stok, diurutkan id ascending.
     *
     * @return Collection<int, Buku>
     */
    private function ambilDataBuku(string $status): Collection
    {
        $query = Buku::orderBy('id', 'asc');

        if ($status === 'Tersedia') {
            $query->where('stok', '>', 5);
        } elseif ($status === 'Menipis') {
            $query->whereBetween('stok', [1, 5]);
        } elseif ($status === 'Habis') {
            $query->where('stok', '<=', 0);
        }

        return $query->get()->map(function (Buku $buku): Buku {
            $buku->setAttribute('status_stok', $this->klasifikasiStok((int) $buku->stok));
            return $buku;
        });
    }

    /**
     * Menghitung rekapitulasi jumlah judul, total eksemplar stok, dan rincian per status.
     *
     * @param  Collection<int, Buku>  $daftarBuku
     * @return array{total_judul: int, total_stok: int, jumlah_tersedia: int, jumlah_menipis: int, jumlah_habis: int}
     */
    private function hitungRekap(Collection $daftarBuku): array
    {
        $totalStok = 0;
        $counts = [
            'Tersedia' => 0,
            'Menipis' => 0,
            'Habis' => 0,
        ];

        foreach ($daftarBuku as $buku) {
            $totalStok += (int) $buku->stok;
            $status = $buku->getAttribute('status_stok');
            if (isset($counts[$status])) {
                $counts[$status]++;
            }
        }

        return [
            'total_judul' => $daftarBuku->count(),
            'total_stok' => $totalStok,
            'jumlah_tersedia' => $counts['Tersedia'],
            'jumlah_menipis' => $counts['Menipis'],
            'jumlah_habis' => $counts['Habis'],
        ];
    }

    /**
     * Menampilkan halaman web laporan inventaris buku E-Perpustakaan.
     */
    public function index(Request $request)
    {
        $status = $this->normalisasiStatus($request->query('status'));
        $daftarBuku = $this->ambilDataBuku($status);
        $rekap = $this->hitungRekap($daftarBuku);

        return view('perpus_laporan_index', [
            'daftarBuku' => $daftarBuku,
            'status' => $status,
            'rekap' => $rekap,
        ]);
    }

    /**
     * Mengekspor laporan inventaris buku ke dokumen PDF (stream atau download).
     */
    public function exportPdf(Request $request)
    {
        $status = $this->normalisasiStatus($request->query('status'));
        $daftarBuku = $this->ambilDataBuku($status);
        $rekap = $this->hitungRekap($daftarBuku);
        $tanggalCetak = date('d-m-Y');

        $pdf = Pdf::loadView('perpus_laporan_pdf', [
            'daftarBuku' => $daftarBuku,
            'status' => $status,
            'rekap' => $rekap,
            'tanggal_cetak' => $tanggalCetak,
        ])->setPaper('a4', 'portrait');

        $namaFile = 'Laporan-Buku-Perpus-' . $status . '-' . date('Ymd') . '.pdf';

        if ($request->query('mode') === 'stream') {
            return $pdf->stream($namaFile);
        }

        return $pdf->download($namaFile);
    }

    /**
     * Mengekspor laporan inventaris buku ke CSV UTF-8 BOM berpemisah titik koma (;).
     */
    public function exportExcel(Request $request)
    {
        $status = $this->normalisasiStatus($request->query('status'));
        $daftarBuku = $this->ambilDataBuku($status);
        $rekap = $this->hitungRekap($daftarBuku);
        $namaFile = 'Laporan-Buku-Perpus-' . $status . '-' . date('Ymd') . '.csv';

        return response()->streamDownload(function () use ($daftarBuku, $rekap): void {
            $handle = fopen('php://output', 'w');

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['No', 'Kode Buku', 'Judul Buku', 'Penulis', 'Stok', 'Status Stok'], ';');

            foreach ($daftarBuku as $index => $buku) {
                fputcsv($handle, [
                    $index + 1,
                    $buku->kode_buku,
                    $buku->judul_buku,
                    $buku->penulis,
                    $buku->stok,
                    $buku->status_stok,
                ], ';');
            }

            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', '', '', 'TOTAL JUDUL BUKU', $rekap['total_judul']], ';');
            fputcsv($handle, ['', '', '', '', 'TOTAL EKSEMPLAR STOK', $rekap['total_stok']], ';');
            fputcsv($handle, ['', '', '', '', 'STOK TERSEDIA (>5)', $rekap['jumlah_tersedia']], ';');
            fputcsv($handle, ['', '', '', '', 'STOK MENIPIS (1-5)', $rekap['jumlah_menipis']], ';');
            fputcsv($handle, ['', '', '', '', 'STOK HABIS (0)', $rekap['jumlah_habis']], ';');

            fclose($handle);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
