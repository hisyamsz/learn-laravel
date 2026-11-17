<?php

namespace Tests\Feature;

use Tests\TestCase;

class Pertemuan13Test extends TestCase
{
    public function test_matakuliah_index(): void
    {
        $response = $this->get('/matakuliah');
        $response->assertStatus(200);
        $response->assertSee('Katalog Mata Kuliah Teknik Informatika');
        $response->assertSee('IF201');
        $response->assertSee('12 SKS');
    }

    public function test_matakuliah_detail(): void
    {
        $response = $this->get('/matakuliah/IF201');
        $response->assertStatus(200);
        $response->assertSee('Pemrograman Web Lanjut');

        // Test 404
        $this->get('/matakuliah/IF999')->assertStatus(404);
    }

    public function test_laboratorium_index(): void
    {
        $response = $this->get('/laboratorium');
        $response->assertStatus(200);
        $response->assertSee('Direktori &amp; Inventaris Laboratorium Komputer', false);
        $response->assertSee('LAB-01');
        $response->assertSee('165 Unit PC');
    }

    public function test_laboratorium_filter(): void
    {
        $response = $this->get('/laboratorium/status/Maintenance');
        $response->assertStatus(200);
        $response->assertSee('LAB-02');
        $response->assertSee('LAB-05');
        $response->assertDontSee('LAB-01');
    }

    public function test_laboratorium_detail(): void
    {
        $response = $this->get('/laboratorium/detail/LAB-01');
        $response->assertStatus(200);
        $response->assertSee('Laboratorium Rekayasa Perangkat Lunak');

        // Test 404
        $this->get('/laboratorium/detail/LAB-999')->assertStatus(404);
    }
}
