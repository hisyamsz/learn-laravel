<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $fillable = [
        'nim',
        'nama',
        'jurusan',
        'ipk',
    ];

    private static $data_mahasiswa = [
        [
            'nim' => '2410114001',
            'nama' => 'Rizky Pratama',
            'prodi' => 'Teknik Informatika',
            'ipk' => 3.85
        ],
        [
            'nim' => '2410114002',
            'nama' => 'Siti Nabila',
            'prodi' => 'Teknik Informatika',
            'ipk' => 3.92
        ],
    ];

    // Fungsi untuk mengambil seluruh data mahasiswa
    public static function ambilSemua()
    {
        return self::$data_mahasiswa;
    }

    // Fungsi untuk mencari 1 mahasiswa berdasarkan NIM
    public static function cariBerdasarkanNim($nim)
    {
        foreach (self::$data_mahasiswa as $mhs) {
            if ($mhs['nim'] === $nim) {
                return $mhs;
            }
        }
        return null; // Jika tidak ditemukan
    }
}
