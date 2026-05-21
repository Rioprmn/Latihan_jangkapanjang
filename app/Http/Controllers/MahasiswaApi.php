<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;


class MahasiswaApi extends Controller
{
    //menampilkan data
    public function index()
    {
        $mahasiswa = Mahasiswa::with('Jurusan')->get();

        if (!$mahasiswa) {
            return response()->json([
            'status' => 404,
            'success' => false,
            'message' => 'data mahasiswa tidak ditemukan'
           ], 404);
        }

        return response()->json([
            'status' => 200,
            'success' => true,
            'message' => 'data mahasiswa berhasil diambil',
            'result' => $mahasiswa
        ], 200);
    }
    //cari mahasiswa by id
    public function show($id)
    {
        $mahasiswa = Mahasiswa::with('Jurusan')->find($id);

        if (!$mahasiswa) {
            return response()->json([
            'status' => 404,
            'success' => false,
            'message' => 'data mahasiswa tidak ditemukan'
           ], 404);
        }

        return response()->json([
            'status' => 200,
            'success' => true,
            'message' => 'data mahasiswa berhasil di update',
            'result' => $mahasiswa
        ], 200);
    }
    //tambah data
    public function store(Request $request)
    {
        $mahasiswa = Mahasiswa::create($request->all());

        return response()->json([
            'status' => 200,
            'success' => true,
            'message' => 'data mahasiswa berhasil di update',
            'result' => $mahasiswa
        ], 201);
    }
    //Delete data
    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::find($id);

        if (!$mahasiswa) {
            return response()->json([
            'success' => false,
            'message' => 'data mahasiswa tidak ditemukan'
            ],404);
        }

        $mahasiswa->delete();

        return response()->json([
            'status' => 200,
            'success' => true,
            'message' => 'data mahasiswa berhasil dihapus'
            ],200);
    }
    //Update data
    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::find($id);
        if (!$mahasiswa) {
            return response()->json([
            'status' => 404,
            'success' => false,
            'message' => 'data mahasiswa tidak ditemukan'
           ], 404);
        }
        $mahasiswa->update($request->all());
        return response()->json([
            'status' => 200,
            'success' => true,
            'message' => 'data mahasiswa berhasil di update',
            'result' => $mahasiswa
        ], 200);    
    }
}
