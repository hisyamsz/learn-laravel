<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MahasiswaApiController extends Controller
{
    /**
     * Menampilkan seluruh data mahasiswa.
     */
    public function index()
    {
        $mahasiswa = Mahasiswa::orderBy('id', 'asc')->get();

        return response()->json([
            'status' => true,
            'pesan' => 'Berhasil mengambil seluruh data mahasiswa',
            'jumlah_data' => $mahasiswa->count(),
            'data' => $mahasiswa,
        ], 200);
    }

    /**
     * Menambahkan data mahasiswa baru.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nim' => 'required|string|max:20|unique:mahasiswas,nim',
            'nama' => 'required|string|max:100',
            'jurusan' => 'required|string|max:100',
            'ipk' => 'required|numeric|between:0,4.00',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan' => 'Validasi data gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        $mahasiswa = Mahasiswa::create($request->only([
            'nim',
            'nama',
            'jurusan',
            'ipk',
        ]));

        return response()->json([
            'status' => true,
            'pesan' => 'Data mahasiswa berhasil ditambahkan',
            'data' => $mahasiswa,
        ], 201);
    }

    /**
     * Menampilkan detail satu mahasiswa berdasarkan ID.
     */
    public function show(string $id)
    {
        $mahasiswa = Mahasiswa::find($id);

        if (!$mahasiswa) {
            return response()->json([
                'status' => false,
                'pesan' => 'Data mahasiswa dengan ID ' . $id . ' tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'pesan' => 'Detail data mahasiswa ditemukan',
            'data' => $mahasiswa,
        ], 200);
    }

    /**
     * Memperbarui data mahasiswa berdasarkan ID.
     */
    public function update(Request $request, string $id)
    {
        $mahasiswa = Mahasiswa::find($id);

        if (!$mahasiswa) {
            return response()->json([
                'status' => false,
                'pesan' => 'Data mahasiswa tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nim' => 'required|string|max:20|unique:mahasiswas,nim,' . $id,
            'nama' => 'required|string|max:100',
            'jurusan' => 'required|string|max:100',
            'ipk' => 'required|numeric|between:0,4.00',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan' => 'Validasi perubahan data gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        $mahasiswa->update($request->only([
            'nim',
            'nama',
            'jurusan',
            'ipk',
        ]));

        return response()->json([
            'status' => true,
            'pesan' => 'Data mahasiswa berhasil diperbarui',
            'data' => $mahasiswa,
        ], 200);
    }

    /**
     * Menghapus data mahasiswa berdasarkan ID.
     */
    public function destroy(string $id)
    {
        $mahasiswa = Mahasiswa::find($id);

        if (!$mahasiswa) {
            return response()->json([
                'status' => false,
                'pesan' => 'Data mahasiswa tidak ditemukan',
            ], 404);
        }

        $mahasiswa->delete();

        return response()->json([
            'status' => true,
            'pesan' => 'Data mahasiswa berhasil dihapus secara permanen',
        ], 200);
    }
}
