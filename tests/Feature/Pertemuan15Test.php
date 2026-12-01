<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Mahasiswa;
use App\Models\User;
use Database\Seeders\Pertemuan15Seeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Pertemuan15Test extends TestCase
{
    use RefreshDatabase;

    public function test_api_mahasiswa_index_returns_empty_list_with_standard_envelope(): void
    {
        $response = $this->getJson('/api/mahasiswa');

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'jumlah_data' => 0,
                'data' => [],
            ])
            ->assertJsonStructure([
                'status',
                'pesan',
                'jumlah_data',
                'data',
            ]);
    }

    public function test_api_mahasiswa_index_returns_records_ordered_by_id_asc(): void
    {
        $m1 = Mahasiswa::create([
            'nim' => '2110114010',
            'nama' => 'Mahasiswa Pertama',
            'jurusan' => 'Teknik Informatika',
            'ipk' => 3.60,
        ]);
        $m2 = Mahasiswa::create([
            'nim' => '2110114011',
            'nama' => 'Mahasiswa Kedua',
            'jurusan' => 'Sistem Informasi',
            'ipk' => 3.70,
        ]);

        $this->getJson('/api/mahasiswa')
            ->assertStatus(200)
            ->assertJson([
                'status' => true,
                'jumlah_data' => 2,
            ])
            ->assertJsonPath('data.0.id', $m1->id)
            ->assertJsonPath('data.1.id', $m2->id);
    }

    public function test_api_mahasiswa_store_creates_record_and_returns_201(): void
    {
        $payload = [
            'nim' => '2110114001',
            'nama' => 'Budi Santoso',
            'jurusan' => 'Teknik Informatika',
            'ipk' => 3.75,
        ];

        $response = $this->postJson('/api/mahasiswa', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'status' => true,
                'data' => [
                    'nim' => '2110114001',
                    'nama' => 'Budi Santoso',
                    'jurusan' => 'Teknik Informatika',
                ],
            ])
            ->assertJsonStructure([
                'status',
                'pesan',
                'data' => ['id', 'nim', 'nama', 'jurusan', 'ipk', 'created_at', 'updated_at'],
            ]);

        $this->assertDatabaseHas('mahasiswas', [
            'nim' => '2110114001',
            'nama' => 'Budi Santoso',
        ]);
    }

    public function test_api_mahasiswa_store_validation_returns_422_json_even_without_accept_header(): void
    {
        Mahasiswa::create([
            'nim' => '2110114001',
            'nama' => 'Budi Santoso',
            'jurusan' => 'Teknik Informatika',
            'ipk' => 3.75,
        ]);

        // Tanpa Accept: application/json (post biasa, bukan postJson)
        $response = $this->post('/api/mahasiswa', [
            'nim' => '2110114001', // duplikat
            'nama' => '',
            'jurusan' => '',
            'ipk' => 4.50, // di luar rentang 0-4.00
        ]);

        $response->assertStatus(422)
            ->assertHeader('Content-Type', 'application/json')
            ->assertJson([
                'status' => false,
            ])
            ->assertJsonStructure([
                'status',
                'pesan',
                'errors' => ['nim', 'nama', 'jurusan', 'ipk'],
            ]);
    }

    public function test_api_mahasiswa_show_returns_record_or_404(): void
    {
        $mhs = Mahasiswa::create([
            'nim' => '2110114002',
            'nama' => 'Siti Aminah',
            'jurusan' => 'Sistem Informasi',
            'ipk' => 3.90,
        ]);

        $this->getJson("/api/mahasiswa/{$mhs->id}")
            ->assertStatus(200)
            ->assertJson([
                'status' => true,
                'data' => [
                    'id' => $mhs->id,
                    'nim' => '2110114002',
                    'nama' => 'Siti Aminah',
                ],
            ]);

        $this->getJson('/api/mahasiswa/9999')
            ->assertStatus(404)
            ->assertJson(['status' => false])
            ->assertJsonStructure(['status', 'pesan']);
    }

    public function test_api_mahasiswa_update_handles_success_own_nim_duplicate_nim_and_404(): void
    {
        $mhs1 = Mahasiswa::create([
            'nim' => '2110114001',
            'nama' => 'Budi Santoso',
            'jurusan' => 'Teknik Informatika',
            'ipk' => 3.50,
        ]);
        $mhs2 = Mahasiswa::create([
            'nim' => '2110114002',
            'nama' => 'Siti Aminah',
            'jurusan' => 'Sistem Informasi',
            'ipk' => 3.80,
        ]);

        // Update dengan NIM milik sendiri harus berhasil
        $this->putJson("/api/mahasiswa/{$mhs1->id}", [
            'nim' => '2110114001',
            'nama' => 'Budi Santoso Updated',
            'jurusan' => 'Teknik Informatika',
            'ipk' => 3.95,
        ])->assertStatus(200)
            ->assertJson([
                'status' => true,
                'data' => [
                    'id' => $mhs1->id,
                    'nama' => 'Budi Santoso Updated',
                ],
            ]);

        // Update dengan NIM milik mahasiswa lain harus 422
        $this->putJson("/api/mahasiswa/{$mhs1->id}", [
            'nim' => $mhs2->nim,
            'nama' => 'Budi',
            'jurusan' => 'TI',
            'ipk' => 3.50,
        ])->assertStatus(422)
            ->assertJson(['status' => false])
            ->assertJsonStructure(['status', 'pesan', 'errors' => ['nim']]);

        // Update ID tidak ada -> 404
        $this->putJson('/api/mahasiswa/9999', [
            'nim' => '2110114099',
            'nama' => 'Ghost',
            'jurusan' => 'TI',
            'ipk' => 3.00,
        ])->assertStatus(404)
            ->assertJson(['status' => false]);
    }

    public function test_api_mahasiswa_destroy_deletes_record_or_returns_404(): void
    {
        $mhs = Mahasiswa::create([
            'nim' => '2110114003',
            'nama' => 'Andi Pratama',
            'jurusan' => 'Teknik Komputer',
            'ipk' => 3.40,
        ]);

        $this->deleteJson("/api/mahasiswa/{$mhs->id}")
            ->assertStatus(200)
            ->assertJson(['status' => true])
            ->assertJsonStructure(['status', 'pesan']);

        $this->assertDatabaseMissing('mahasiswas', ['id' => $mhs->id]);

        $this->deleteJson('/api/mahasiswa/9999')
            ->assertStatus(404)
            ->assertJson(['status' => false]);
    }

    public function test_api_buku_index_returns_list_ordered_by_id_asc(): void
    {
        $b1 = Buku::create([
            'kode_buku' => 'BK-001',
            'judul_buku' => 'Pemrograman Web Lanjut',
            'penulis' => 'Budi Raharjo',
            'stok' => 10,
        ]);
        $b2 = Buku::create([
            'kode_buku' => 'BK-002',
            'judul_buku' => 'Basis Data Relasional',
            'penulis' => 'Abdul Kadir',
            'stok' => 5,
        ]);

        $this->getJson('/api/buku')
            ->assertStatus(200)
            ->assertJson([
                'status' => true,
                'jumlah_data' => 2,
            ])
            ->assertJsonPath('data.0.id', $b1->id)
            ->assertJsonPath('data.1.id', $b2->id);
    }

    public function test_api_buku_store_creates_record_and_validates_strictly(): void
    {
        $this->postJson('/api/buku', [
            'kode_buku' => 'BK-101',
            'judul_buku' => 'Clean Architecture',
            'penulis' => 'Robert C. Martin',
            'stok' => 7,
        ])->assertStatus(201)
            ->assertJson([
                'status' => true,
                'data' => [
                    'kode_buku' => 'BK-101',
                    'judul_buku' => 'Clean Architecture',
                    'stok' => 7,
                ],
            ]);

        $this->assertDatabaseHas('bukus', ['kode_buku' => 'BK-101']);

        // Validasi gagal tanpa Accept: application/json (duplikat kode_buku, stok negatif, non-integer)
        $this->post('/api/buku', [
            'kode_buku' => 'BK-101',
            'judul_buku' => '',
            'penulis' => '',
            'stok' => -3,
        ])->assertStatus(422)
            ->assertHeader('Content-Type', 'application/json')
            ->assertJson(['status' => false])
            ->assertJsonStructure([
                'status',
                'pesan',
                'errors' => ['kode_buku', 'judul_buku', 'penulis', 'stok'],
            ]);

        $this->postJson('/api/buku', [
            'kode_buku' => 'BK-102',
            'judul_buku' => 'Buku Uji Stok',
            'penulis' => 'Penulis Uji',
            'stok' => 'bukan-angka',
        ])->assertStatus(422)
            ->assertJson(['status' => false])
            ->assertJsonStructure([
                'status',
                'pesan',
                'errors' => ['stok'],
            ]);
    }

    public function test_api_buku_show_update_and_destroy(): void
    {
        $b1 = Buku::create([
            'kode_buku' => 'BK-201',
            'judul_buku' => 'Laravel 12 Praktis',
            'penulis' => 'Tim Dosen',
            'stok' => 12,
        ]);
        $b2 = Buku::create([
            'kode_buku' => 'BK-202',
            'judul_buku' => 'Algoritma & Struktur Data',
            'penulis' => 'Rinaldi Munir',
            'stok' => 4,
        ]);

        // Show 200 & 404
        $this->getJson("/api/buku/{$b1->id}")
            ->assertStatus(200)
            ->assertJson([
                'status' => true,
                'data' => ['kode_buku' => 'BK-201'],
            ]);

        $this->getJson('/api/buku/9999')
            ->assertStatus(404)
            ->assertJson(['status' => false]);

        // Update dengan kode_buku sendiri -> 200
        $this->putJson("/api/buku/{$b1->id}", [
            'kode_buku' => 'BK-201',
            'judul_buku' => 'Laravel 12 Edisi Revisi',
            'penulis' => 'Tim Dosen',
            'stok' => 15,
        ])->assertStatus(200)
            ->assertJson([
                'status' => true,
                'data' => ['judul_buku' => 'Laravel 12 Edisi Revisi', 'stok' => 15],
            ]);

        // Update dengan kode_buku milik buku lain / stok negatif -> 422
        $this->putJson("/api/buku/{$b1->id}", [
            'kode_buku' => $b2->kode_buku,
            'judul_buku' => 'Judul',
            'penulis' => 'Penulis',
            'stok' => -1,
        ])->assertStatus(422)
            ->assertJson(['status' => false])
            ->assertJsonStructure(['status', 'pesan', 'errors' => ['kode_buku', 'stok']]);

        // Update ID tidak ada -> 404
        $this->putJson('/api/buku/9999', [
            'kode_buku' => 'BK-999',
            'judul_buku' => 'X',
            'penulis' => 'Y',
            'stok' => 1,
        ])->assertStatus(404);

        // Destroy 200 & 404
        $this->deleteJson("/api/buku/{$b1->id}")
            ->assertStatus(200)
            ->assertJson(['status' => true]);

        $this->assertDatabaseMissing('bukus', ['id' => $b1->id]);

        $this->deleteJson('/api/buku/9999')
            ->assertStatus(404)
            ->assertJson(['status' => false]);
    }

    public function test_web_clients_are_publicly_accessible_and_dashboard_links_katalog_api(): void
    {
        $this->get('/client-mahasiswa')
            ->assertStatus(200)
            ->assertSee('/api/mahasiswa')
            ->assertSee('Portal Konsumen');

        $this->get('/perpus/katalog-api')
            ->assertStatus(200)
            ->assertSee('/api/buku')
            ->assertSee('Katalog Buku');

        $user = User::create([
            'name' => 'Anggota Perpus',
            'email' => 'anggota15@kampus.ac.id',
            'password' => bcrypt('password123'),
            'role' => 'anggota',
        ]);

        $this->actingAs($user)
            ->get('/perpus/dashboard')
            ->assertStatus(200)
            ->assertSee('/perpus/katalog-api');
    }

    public function test_pertemuan_13_mahasiswa_routes_remain_functional(): void
    {
        $this->get('/mahasiswa')
            ->assertStatus(200)
            ->assertSee('Rizky Pratama');

        $this->get('/mahasiswa/2410114001')
            ->assertStatus(200)
            ->assertSee('Rizky Pratama');

        $this->get('/mahasiswa/0000000000')
            ->assertStatus(404);
    }

    public function test_pertemuan_15_seeder_populates_sample_data_idempotently(): void
    {
        $this->seed(Pertemuan15Seeder::class);
        $firstMahasiswaCount = Mahasiswa::count();
        $firstBukuCount = Buku::count();

        $this->assertGreaterThanOrEqual(3, $firstMahasiswaCount);
        $this->assertGreaterThanOrEqual(3, $firstBukuCount);

        // Jalankan ulang untuk memastikan idempoten (tidak duplikat)
        $this->seed(Pertemuan15Seeder::class);

        $this->assertSame($firstMahasiswaCount, Mahasiswa::count());
        $this->assertSame($firstBukuCount, Buku::count());
    }
}
