<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Pertemuan14Test extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_access_register_and_login_pages(): void
    {
        $this->get('/register')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
        $this->get('/perpus/register')->assertStatus(200);
        $this->get('/perpus/login')->assertStatus(200);
    }

    public function test_guest_is_redirected_when_accessing_protected_pages(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/panel-admin')->assertRedirect('/login');
        $this->get('/krs-mahasiswa')->assertRedirect('/login');
        $this->get('/perpus/dashboard')->assertRedirect('/login');
        $this->get('/perpus/kelola-buku')->assertRedirect('/login');
        $this->get('/perpus/pinjam-buku')->assertRedirect('/login');
    }

    public function test_registration_portal_akademik(): void
    {
        $response = $this->post('/register', [
            'name' => 'Budi Mahasiswa',
            'email' => 'budi@kampus.ac.id',
            'password' => 'password123',
            'role' => 'mahasiswa',
        ]);

        $response->assertRedirect('/login');
        $this->assertDatabaseHas('users', [
            'email' => 'budi@kampus.ac.id',
            'role' => 'mahasiswa',
        ]);
    }

    public function test_mahasiswa_authorization(): void
    {
        $mhs = User::factory()->create([
            'role' => 'mahasiswa',
        ]);

        // Mahasiswa can access dashboard & krs-mahasiswa
        $this->actingAs($mhs)->get('/dashboard')->assertStatus(200);
        $this->actingAs($mhs)->get('/krs-mahasiswa')->assertStatus(200);

        // Mahasiswa cannot access panel-admin (403)
        $this->actingAs($mhs)->get('/panel-admin')->assertStatus(403);
    }

    public function test_admin_authorization(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        // Admin can access dashboard & panel-admin
        $this->actingAs($admin)->get('/dashboard')->assertStatus(200);
        $this->actingAs($admin)->get('/panel-admin')->assertStatus(200);

        // Admin cannot access krs-mahasiswa (403)
        $this->actingAs($admin)->get('/krs-mahasiswa')->assertStatus(403);
    }

    public function test_registration_perpustakaan(): void
    {
        $response = $this->post('/perpus/register', [
            'name' => 'Siti Anggota',
            'email' => 'siti@perpus.ac.id',
            'password' => 'password123',
            'role' => 'anggota',
        ]);

        $response->assertRedirect('/perpus/login');
        $this->assertDatabaseHas('users', [
            'email' => 'siti@perpus.ac.id',
            'role' => 'anggota',
        ]);
    }

    public function test_anggota_authorization_perpustakaan(): void
    {
        $anggota = User::factory()->create([
            'role' => 'anggota',
        ]);

        // Anggota can access perpus dashboard & pinjam-buku
        $this->actingAs($anggota)->get('/perpus/dashboard')->assertStatus(200);
        $this->actingAs($anggota)->get('/perpus/pinjam-buku')->assertStatus(200);

        // Anggota cannot access kelola-buku (403)
        $this->actingAs($anggota)->get('/perpus/kelola-buku')->assertStatus(403);
    }

    public function test_pustakawan_authorization_perpustakaan(): void
    {
        $pustakawan = User::factory()->create([
            'role' => 'pustakawan',
        ]);

        // Pustakawan can access perpus dashboard & kelola-buku
        $this->actingAs($pustakawan)->get('/perpus/dashboard')->assertStatus(200);
        $this->actingAs($pustakawan)->get('/perpus/kelola-buku')->assertStatus(200);

        // Pustakawan cannot access pinjam-buku (403)
        $this->actingAs($pustakawan)->get('/perpus/pinjam-buku')->assertStatus(403);
    }
}
