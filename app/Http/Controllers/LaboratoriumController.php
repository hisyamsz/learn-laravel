<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laboratorium;

class LaboratoriumController extends Controller
{
    // Fungsi untuk menampilkan seluruh data laboratorium
    public function index()
    {
        $labs = Laboratorium::ambilSemuaLab();

        $total_pc = 0;
        foreach ($labs as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        return view('lab_index', [
            'judul_halaman' => 'Direktori & Inventaris Laboratorium Komputer',
            'daftar_lab' => $labs,
            'total_pc' => $total_pc,
            'filter_aktif' => 'Semua'
        ]);
    }

    // Fungsi untuk menampilkan detail satu laboratorium berdasarkan kode
    public function detail($kode)
    {
        $lab = Laboratorium::cariKodeLab($kode);

        if (!$lab) {
            abort(404, 'Data Laboratorium dengan kode ' . $kode . ' tidak ditemukan.');
        }

        return view('lab_detail', [
            'lab' => $lab
        ]);
    }

    // Fungsi untuk memfilter laboratorium berdasarkan status
    public function statusLab($status = 'Tersedia')
    {
        $labs = Laboratorium::filterBerdasarkanStatus($status);

        $total_pc = 0;
        foreach ($labs as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        return view('lab_index', [
            'judul_halaman' => 'Direktori Laboratorium - Status: ' . ucfirst($status),
            'daftar_lab' => $labs,
            'total_pc' => $total_pc,
            'filter_aktif' => $status
        ]);
    }
}
