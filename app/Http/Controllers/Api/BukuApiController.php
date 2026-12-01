<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BukuApiController extends Controller
{
    /**
     * Menampilkan seluruh data katalog buku.
     */
    public function index()
    {
        $buku = Buku::orderBy('id', 'asc')->get();

        return response()->json([
            'status' => true,
            'pesan' => 'Berhasil mengambil seluruh data buku',
            'jumlah_data' => $buku->count(),
            'data' => $buku,
        ], 200);
    }

    /**
     * Menambahkan data buku baru ke katalog.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_buku' => 'required|string|max:50|unique:bukus,kode_buku',
            'judul_buku' => 'required|string|max:150',
            'penulis' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan' => 'Validasi data buku gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        $buku = Buku::create($request->only([
            'kode_buku',
            'judul_buku',
            'penulis',
            'stok',
        ]));

        return response()->json([
            'status' => true,
            'pesan' => 'Data buku berhasil ditambahkan',
            'data' => $buku,
        ], 201);
    }

    /**
     * Menampilkan detail satu buku berdasarkan ID.
     */
    public function show(string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status' => false,
                'pesan' => 'Data buku dengan ID ' . $id . ' tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'pesan' => 'Detail data buku ditemukan',
            'data' => $buku,
        ], 200);
    }

    /**
     * Memperbarui data buku berdasarkan ID.
     */
    public function update(Request $request, string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status' => false,
                'pesan' => 'Data buku tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'kode_buku' => 'required|string|max:50|unique:bukus,kode_buku,' . $id,
            'judul_buku' => 'required|string|max:150',
            'penulis' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan' => 'Validasi perubahan data buku gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        $buku->update($request->only([
            'kode_buku',
            'judul_buku',
            'penulis',
            'stok',
        ]));

        return response()->json([
            'status' => true,
            'pesan' => 'Data buku berhasil diperbarui',
            'data' => $buku,
        ], 200);
    }

    /**
     * Menghapus data buku berdasarkan ID.
     */
    public function destroy(string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status' => false,
                'pesan' => 'Data buku tidak ditemukan',
            ], 404);
        }

        $buku->delete();

        return response()->json([
            'status' => true,
            'pesan' => 'Data buku berhasil dihapus secara permanen',
        ], 200);
    }
}
