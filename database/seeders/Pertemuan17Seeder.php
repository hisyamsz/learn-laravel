<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class Pertemuan17Seeder extends Seeder
{
    /**
     * Mengisi data contoh koleksi buku untuk semua kategori status stok secara idempoten.
     */
    public function run(): void
    {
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
            [
                'kode_buku' => 'BK-004',
                'judul_buku' => 'Algoritma dan Struktur Data',
                'penulis' => 'Rinaldi Munir',
                'stok' => 2,
            ],
            [
                'kode_buku' => 'BK-005',
                'judul_buku' => 'Rekayasa Perangkat Lunak Terapan',
                'penulis' => 'Rosa A.S',
                'stok' => 0,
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
