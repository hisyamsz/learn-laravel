<?php

namespace App\Models;

class Laboratorium
{
    private static $daftar_lab = [
        [
            'kode_lab' => 'LAB-01',
            'nama_lab' => 'Laboratorium Rekayasa Perangkat Lunak',
            'penanggung_jawab' => 'Ahmad Fauzi, M.Kom.',
            'kapasitas_pc' => 35,
            'status' => 'Tersedia',
            'fasilitas' => '35 Unit PC Core i7 RAM 16GB, Smart TV 65 Inch, AC, Whiteboard, Gigabit LAN'
        ],
        [
            'kode_lab' => 'LAB-02',
            'nama_lab' => 'Laboratorium Jaringan & Keamanan Siber',
            'penanggung_jawab' => 'Rina Wijaya, S.Kom., M.T.',
            'kapasitas_pc' => 30,
            'status' => 'Sedang Maintenance',
            'fasilitas' => '30 Unit PC Core i5, Cisco Router & Switch Rack, Crimping Tool Kit, Server Rack, AC'
        ],
        [
            'kode_lab' => 'LAB-03',
            'nama_lab' => 'Laboratorium Kecerdasan Buatan & Data Science',
            'penanggung_jawab' => 'Dr. Budi Santoso, M.Kom.',
            'kapasitas_pc' => 28,
            'status' => 'Tersedia',
            'fasilitas' => '28 Unit PC GPU RTX 4070 RAM 32GB, Proyektor Laser, Sound System, AC, Akses Dedicated Internet'
        ],
        [
            'kode_lab' => 'LAB-04',
            'nama_lab' => 'Laboratorium Multimedia & Game Development',
            'penanggung_jawab' => 'Septa, S.Kom., M.Kom.',
            'kapasitas_pc' => 32,
            'status' => 'Tersedia',
            'fasilitas' => '32 Unit iMac 24 Inch M3, Drawing Tablet Wacom, VR Headset Oculus Quest 2, Soundproof Studio, AC'
        ],
        [
            'kode_lab' => 'LAB-05',
            'nama_lab' => 'Laboratorium Komputasi Dasar & Algoritma',
            'penanggung_jawab' => 'Siti Nurhaliza, M.Cs.',
            'kapasitas_pc' => 40,
            'status' => 'Sedang Maintenance',
            'fasilitas' => '40 Unit PC Core i5 RAM 8GB, Proyektor Epson, Audio System, AC, Centralized UPS'
        ]
    ];

    // Method 1: Mengembalikan seluruh data lab
    public static function ambilSemuaLab()
    {
        return self::$daftar_lab;
    }

    // Method 2: Mengembalikan satu data lab spesifik
    public static function cariKodeLab($kode)
    {
        foreach (self::$daftar_lab as $lab) {
            if (strtoupper($lab['kode_lab']) === strtoupper($kode)) {
                return $lab;
            }
        }
        return null;
    }

    // Method 3: Mengembalikan daftar lab berdasarkan statusnya
    public static function filterBerdasarkanStatus($status)
    {
        $hasil = [];
        $cari = strtolower(trim($status));
        foreach (self::$daftar_lab as $lab) {
            $labStatus = strtolower($lab['status']);
            if ($cari === 'all' || $cari === 'semua') {
                return self::$daftar_lab;
            }
            if ($cari === 'maintenance' && str_contains($labStatus, 'maintenance')) {
                $hasil[] = $lab;
            } elseif ($labStatus === $cari || str_contains($labStatus, $cari)) {
                $hasil[] = $lab;
            }
        }
        return $hasil;
    }
}
