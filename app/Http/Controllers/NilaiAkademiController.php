<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NilaiAkademiController extends Controller
{
    private $data_mahasiswa = [
        '231011401796' => [
            'nama' => 'Rizky',
            'prodi' => 'Teknik Informatika',
            'total_mutu' => 76,
        ],
        '231011401296' => [
            'nama' => 'Oki',
            'prodi' => 'Teknik Informatika',
            'total_mutu' => 76,
        ],
        '231011401236' => [
            'nama' => 'Dan',
            'prodi' => 'Teknik Informatika',
            'total_mutu' => 76,
        ]
    ];

    public function index()
    {
        return view('nilai_index', [
            'mahasiswa' => $this->data_mahasiswa
        ]);
    }

    public function hitungIP(Request $request, $nim)
    {
        if (!isset($this->data_mahasiswa[$nim])) {
            Log::warning("Percobaan akses NIM tidak terdaftar: " . $nim);
            abort(404, "Mahasiswa dengan NIM {$nim} di database akademik.");
        };

        $mhs = $this->data_mahasiswa[$nim];
        if ($request->query('debug') == '1') {
            dd([
                'INFO_DEBUG' => 'Memeriksa isi data mentah sebelum dihitung',
                'nim' => $nim,
                'data_mahasiswa' => $mhs
            ]);
        }
    }
}
