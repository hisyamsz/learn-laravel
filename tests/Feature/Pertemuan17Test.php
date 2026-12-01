<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\User;
use Database\Seeders\Pertemuan17Seeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Pertemuan17Test extends TestCase
{
    use RefreshDatabase;

    public function test_latihan_17_laporan_index_renders_all_transactions_and_print_hooks(): void
    {
        $response = $this->get('/laporan');

        $response->assertStatus(200);
        $response->assertSee('TRX-001');
        $response->assertSee('TRX-002');
        $response->assertSee('TRX-003');
        $response->assertSee('TRX-004');
        $response->assertSee('TRX-005');
        $response->assertSee('4.500.000');
        $response->assertSee('1.900.000');
        $response->assertSee('2.600.000');
        $response->assertSee('@media print', false);
        $response->assertSee('no-print', false);
        $response->assertSee('window.print()', false);
    }

    public function test_latihan_17_laporan_index_filters_pemasukan_and_pengeluaran_and_syncs_links(): void
    {
        $pemasukan = $this->get('/laporan?kategori=Pemasukan');
        $pemasukan->assertStatus(200);
        $pemasukan->assertSee('TRX-001');
        $pemasukan->assertSee('TRX-003');
        $pemasukan->assertDontSee('TRX-002');
        $pemasukan->assertDontSee('TRX-004');
        $pemasukan->assertDontSee('TRX-005');
        $pemasukan->assertSee('Rp 4.500.000');
        $pemasukan->assertSee('Rp 0');
        $pemasukan->assertSee('/laporan/pdf?kategori=Pemasukan&amp;mode=stream', false);
        $pemasukan->assertSee('/laporan/pdf?kategori=Pemasukan&amp;mode=download', false);
        $pemasukan->assertSee('/laporan/excel?kategori=Pemasukan', false);

        $pengeluaran = $this->get('/laporan?kategori=Pengeluaran');
        $pengeluaran->assertStatus(200);
        $pengeluaran->assertSee('TRX-002');
        $pengeluaran->assertSee('TRX-004');
        $pengeluaran->assertSee('TRX-005');
        $pengeluaran->assertDontSee('TRX-001');
        $pengeluaran->assertDontSee('TRX-003');
        $pengeluaran->assertSee('Rp 1.900.000');
        $pengeluaran->assertSee('Rp -1.900.000');
    }

    public function test_latihan_17_laporan_pdf_supports_download_and_stream_modes(): void
    {
        $today = date('Ymd');

        $download = $this->get('/laporan/pdf?kategori=Pengeluaran&mode=download');
        $download->assertStatus(200);
        $download->assertHeader('Content-Type', 'application/pdf');
        $dispositionDownload = (string) $download->headers->get('Content-Disposition');
        $this->assertStringContainsString('attachment', $dispositionDownload);
        $this->assertStringContainsString("Laporan-Kas-Pengeluaran-{$today}.pdf", $dispositionDownload);
        $this->assertStringStartsWith('%PDF-', $download->getContent());

        $defaultMode = $this->get('/laporan/pdf?kategori=Semua');
        $defaultMode->assertStatus(200);
        $this->assertStringContainsString('attachment', (string) $defaultMode->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('%PDF-', $defaultMode->getContent());

        $stream = $this->get('/laporan/pdf?kategori=Pemasukan&mode=stream');
        $stream->assertStatus(200);
        $stream->assertHeader('Content-Type', 'application/pdf');
        $dispositionStream = (string) $stream->headers->get('Content-Disposition');
        $this->assertStringContainsString('inline', $dispositionStream);
        $this->assertStringContainsString("Laporan-Kas-Pemasukan-{$today}.pdf", $dispositionStream);
        $this->assertStringStartsWith('%PDF-', $stream->getContent());
    }

    public function test_latihan_17_laporan_excel_streams_utf8_bom_semicolon_csv_with_recap(): void
    {
        $today = date('Ymd');
        $response = $this->get('/laporan/excel?kategori=Pemasukan');

        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('Content-Type'));
        $disposition = (string) $response->headers->get('Content-Disposition');
        $this->assertStringContainsString('attachment', $disposition);
        $this->assertStringContainsString("Laporan-Kas-Pemasukan-{$today}.csv", $disposition);

        $content = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $content);
        $this->assertStringContainsString('No;"Kode Transaksi";Tanggal;Keterangan;Kategori;"Nominal (Rp)"', $content);
        $this->assertStringContainsString('TRX-001', $content);
        $this->assertStringContainsString('TRX-003', $content);
        $this->assertStringNotContainsString('TRX-002', $content);
        $this->assertStringContainsString('TOTAL PEMASUKAN', $content);
        $this->assertStringContainsString('TOTAL PENGELUARAN', $content);
        $this->assertStringContainsString('SALDO AKHIR', $content);
        $this->assertStringContainsString('4500000', $content);
    }

    public function test_tugas_17_perpus_laporan_displays_books_filters_status_and_handles_empty_and_invalid(): void
    {
        $emptyResponse = $this->get('/perpus/laporan');
        $emptyResponse->assertStatus(200);
        $emptyResponse->assertSee('Belum ada data buku');

        Buku::create(['kode_buku' => 'BK-101', 'judul_buku' => 'Buku Stok Banyak', 'penulis' => 'Penulis A', 'stok' => 12]);
        Buku::create(['kode_buku' => 'BK-102', 'judul_buku' => 'Buku Stok Menipis', 'penulis' => 'Penulis B', 'stok' => 3]);
        Buku::create(['kode_buku' => 'BK-103', 'judul_buku' => 'Buku Stok Habis', 'penulis' => 'Penulis C', 'stok' => 0]);

        $all = $this->get('/perpus/laporan');
        $all->assertStatus(200);
        $all->assertSee('BK-101');
        $all->assertSee('BK-102');
        $all->assertSee('BK-103');
        $all->assertSee('Tersedia');
        $all->assertSee('Menipis');
        $all->assertSee('Habis');
        $all->assertSee('@media print', false);
        $all->assertSee('no-print', false);
        $all->assertSee('window.print()', false);

        $tersedia = $this->get('/perpus/laporan?status=Tersedia');
        $tersedia->assertStatus(200);
        $tersedia->assertSee('BK-101');
        $tersedia->assertDontSee('BK-102');
        $tersedia->assertDontSee('BK-103');
        $tersedia->assertSee('/perpus/laporan/pdf?status=Tersedia&amp;mode=stream', false);
        $tersedia->assertSee('/perpus/laporan/pdf?status=Tersedia&amp;mode=download', false);
        $tersedia->assertSee('/perpus/laporan/excel?status=Tersedia', false);

        $menipis = $this->get('/perpus/laporan?status=Menipis');
        $menipis->assertStatus(200);
        $menipis->assertSee('BK-102');
        $menipis->assertDontSee('BK-101');
        $menipis->assertDontSee('BK-103');

        $habis = $this->get('/perpus/laporan?status=Habis');
        $habis->assertStatus(200);
        $habis->assertSee('BK-103');
        $habis->assertDontSee('BK-101');
        $habis->assertDontSee('BK-102');

        $invalid = $this->get('/perpus/laporan?status=TidakValid');
        $invalid->assertStatus(200);
        $invalid->assertSee('Status: Semua');
        $invalid->assertSee('BK-101');
        $invalid->assertSee('BK-102');
        $invalid->assertSee('BK-103');
    }

    public function test_tugas_17_perpus_laporan_pdf_supports_download_and_stream_modes(): void
    {
        Buku::create(['kode_buku' => 'BK-201', 'judul_buku' => 'Laravel Praktis', 'penulis' => 'Andi', 'stok' => 3]);
        $today = date('Ymd');

        $download = $this->get('/perpus/laporan/pdf?status=Menipis&mode=download');
        $download->assertStatus(200);
        $download->assertHeader('Content-Type', 'application/pdf');
        $dispositionDownload = (string) $download->headers->get('Content-Disposition');
        $this->assertStringContainsString('attachment', $dispositionDownload);
        $this->assertStringContainsString("Laporan-Buku-Perpus-Menipis-{$today}.pdf", $dispositionDownload);
        $this->assertStringStartsWith('%PDF-', $download->getContent());

        $stream = $this->get('/perpus/laporan/pdf?status=Menipis&mode=stream');
        $stream->assertStatus(200);
        $stream->assertHeader('Content-Type', 'application/pdf');
        $dispositionStream = (string) $stream->headers->get('Content-Disposition');
        $this->assertStringContainsString('inline', $dispositionStream);
        $this->assertStringContainsString("Laporan-Buku-Perpus-Menipis-{$today}.pdf", $dispositionStream);
        $this->assertStringStartsWith('%PDF-', $stream->getContent());
    }

    public function test_tugas_17_perpus_laporan_excel_streams_utf8_bom_semicolon_csv_with_recap(): void
    {
        Buku::create(['kode_buku' => 'BK-301', 'judul_buku' => 'Algoritma Lanjut', 'penulis' => 'Rinaldi', 'stok' => 10]);
        Buku::create(['kode_buku' => 'BK-302', 'judul_buku' => 'Jaringan Dasar', 'penulis' => 'Budi', 'stok' => 2]);
        $today = date('Ymd');

        $response = $this->get('/perpus/laporan/excel?status=Tersedia');
        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('Content-Type'));
        $disposition = (string) $response->headers->get('Content-Disposition');
        $this->assertStringContainsString('attachment', $disposition);
        $this->assertStringContainsString("Laporan-Buku-Perpus-Tersedia-{$today}.csv", $disposition);

        $content = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $content);
        $this->assertStringContainsString('No;"Kode Buku";"Judul Buku";Penulis;Stok;"Status Stok"', $content);
        $this->assertStringContainsString('BK-301', $content);
        $this->assertStringNotContainsString('BK-302', $content);
        $this->assertStringContainsString('TOTAL JUDUL BUKU', $content);
        $this->assertStringContainsString('TOTAL EKSEMPLAR STOK', $content);
        $this->assertStringContainsString('STOK TERSEDIA (>5)', $content);
        $this->assertStringContainsString('STOK MENIPIS (1-5)', $content);
        $this->assertStringContainsString('STOK HABIS (0)', $content);
    }

    public function test_perpus_dashboard_displays_navigation_link_to_perpus_laporan(): void
    {
        $user = User::factory()->create(['role' => 'pustakawan']);

        $response = $this->actingAs($user)->get('/perpus/dashboard');
        $response->assertStatus(200);
        $response->assertSee('/perpus/laporan');
    }

    public function test_pertemuan_17_seeder_populates_all_stock_statuses_idempotently(): void
    {
        $this->seed(Pertemuan17Seeder::class);
        $countAfterFirstRun = Buku::count();

        $this->assertTrue(Buku::where('stok', '>', 5)->exists());
        $this->assertTrue(Buku::whereBetween('stok', [1, 5])->exists());
        $this->assertTrue(Buku::where('stok', '<=', 0)->exists());

        $this->seed(Pertemuan17Seeder::class);
        $this->assertSame($countAfterFirstRun, Buku::count());
    }
}
