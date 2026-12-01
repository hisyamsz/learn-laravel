<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class Pertemuan15Seeder extends Seeder
{
    /**
     * Mengisi data contoh mahasiswa dan katalog buku secara idempoten.
     */
    public function run(): void
    {
        $mahasiswaSamples = [
            [
                'nim' => '2110114001',
                'nama' => 'Budi Santoso',
                'jurusan' => 'Teknik Informatika',
                'ipk' => 3.75,
            ],
            [
                'nim' => '2110114002',
                'nama' => 'Siti Aminah',
                'jurusan' => 'Sistem Informasi',
                'ipk' => 3.90,
            ],
            [
                'nim' => '2110114003',
                'nama' => 'Andi Pratama',
                'jurusan' => 'Teknik Komputer',
                'ipk' => 3.55,
            ],
        ];

        foreach ($mahasiswaSamples as $data) {
            Mahasiswa::firstOrCreate(
                ['nim' => $data['nim']],
                $data
            );
        }

        $bukuSamples = [
            [
                'kode_buku' => 'BK-001',
                'judul_buku' => 'Pemrograman Web Lanjut dengan Laravel',
                'penulis' => 'Budi Raharjo',
                'stok' => 10,
            ],
            [
                'kode_buku' => 'BK-002',
                'judul_buku' => 'Basis Data Relasional & SQL',
                'penulis' => 'Abdul Kadir',
                'stok' => 8,
            ],
            [
                'kode_buku' => 'BK-003',
                'judul_buku' => 'Arsitektur RESTful API Modern',
                'penulis' => 'Rinaldi Munir',
                'stok' => 5,
            ],
        ];

        foreach ($bukuSamples as $data) {
            Buku::firstOrCreate(
                ['kode_buku' => $data['kode_buku']],
                $data
            );
        }
    }
}
