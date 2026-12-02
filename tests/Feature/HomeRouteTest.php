<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeRouteTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_route_lists_modules_13_to_17_with_working_links(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertViewIs('home');

        $expectedTexts = [
            'Pertemuan 13',
            'Pertemuan 14',
            'Pertemuan 15',
            'Pertemuan 16',
            'Pertemuan 17',
            '/mahasiswa',
            '/matakuliah',
            '/laboratorium',
            '/register',
            '/login',
            '/perpus/login',
            '/client-mahasiswa',
            '/perpus/katalog-api',
            '/api/mahasiswa',
            '/api/buku',
            '/uji-nilai',
            '/uji-nilai/hitung/2310114017976',
            '/laporan',
            '/perpus/laporan',
        ];

        foreach ($expectedTexts as $text) {
            $response->assertSee($text, false);
        }
    }

    public function test_home2_route_lists_modules_13_to_17(): void
    {
        $response = $this->get('/home2');

        $response->assertStatus(200);
        $response->assertViewIs('home2');

        foreach (['Pertemuan 13', 'Pertemuan 14', 'Pertemuan 15', 'Pertemuan 16', 'Pertemuan 17', '/matakuliah', '/perpus/login', '/client-mahasiswa', '/uji-nilai', '/perpus/laporan'] as $text) {
            $response->assertSee($text, false);
        }
    }

    public function test_public_get_links_from_home_respond_as_expected(): void
    {
        $okRoutes = [
            '/mahasiswa',
            '/mahasiswa/2410114001',
            '/matakuliah',
            '/matakuliah/IF201',
            '/matakuliah/IF305',
            '/laboratorium',
            '/laboratorium/status/Tersedia',
            '/laboratorium/status/Maintenance',
            '/laboratorium/detail/LAB-01',
            '/register',
            '/login',
            '/perpus/register',
            '/perpus/login',
            '/client-mahasiswa',
            '/perpus/katalog-api',
            '/api/mahasiswa',
            '/api/buku',
            '/uji-nilai',
            '/uji-nilai/hitung/2310114017976',
            '/uji-nilai/hitung/2410114003',
            '/laporan',
            '/laporan?kategori=Pemasukan',
            '/laporan?kategori=Pengeluaran',
            '/laporan/excel?kategori=Semua',
            '/perpus/laporan',
            '/perpus/laporan?status=Tersedia',
            '/perpus/laporan?status=Menipis',
            '/perpus/laporan?status=Habis',
            '/perpus/laporan/excel?status=Semua',
        ];

        foreach ($okRoutes as $uri) {
            $this->get($uri)->assertStatus(200);
        }

        $this->get('/matakuliah/IF999')->assertStatus(404);
        $this->get('/uji-nilai/hitung/99999999')->assertStatus(404);
    }
}
