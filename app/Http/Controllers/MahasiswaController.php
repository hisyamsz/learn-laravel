<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = Mahasiswa::ambilSemua();

        return view('mahasiswa_index', [
            'daftar_mhs' => $mahasiswa
        ]);
    }

    public function detail($nim)
    {
        $mhs = Mahasiswa::cariBerdasarkanNim($nim);

        if (!$mhs) {
            abort(404, 'Data Mahasiswa tidak ditemukan.');
        }

        return "NIM: " . $mhs['nim'] . " | Nama: " . $mhs['nama'] . " | Prodi: " . $mhs['prodi'] . " | IPK: " . $mhs['ipk'];
    }
}
