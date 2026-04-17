<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // 1. Menampilkan semua data mahasiswa beserta relasi jurusannya
public function index(Request $request)
{
    $search = $request->input('search');

    $mahasiswas = Mahasiswa::with('jurusan')
        ->when($search, function($query, $search) {
            return $query->where('nama', 'LIKE', "%{$search}%")
                         ->orWhere('nim', 'LIKE', "%{$search}%")
                         ->orWhereHas('jurusan', function($q) use ($search) {
                             $q->where('nama_jurusan', 'LIKE', "%{$search}%");
                         });
        })->paginate(5);

    return view('mahasiswa.index', compact('mahasiswas', 'search'));
}

    // 2. Menampilkan form tambah data
    public function create()
    {
        // Mengambil semua data jurusan untuk ditampilkan di pilihan dropdown (select)
        $jurusans = Jurusan::all();
        return view('mahasiswa.create', compact('jurusans'));
    }

    // 3. Menyimpan data mahasiswa baru
    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|string|unique:mahasiswa,nim', // NIM tidak boleh sama/ganda
            'nama' => 'required|string|max:255',
            'id_jurusan' => 'required|exists:jurusan,id_jurusan',
        ]);

        Mahasiswa::create($request->all());

        return redirect()->route('mahasiswa.index')->with('success', 'Data Mahasiswa berhasil ditambahkan!');
    }

    // 4. Menampilkan form edit data
    public function edit($id_mahasiswa)
    {
        $mahasiswa = Mahasiswa::findOrFail($id_mahasiswa);
        $jurusans = Jurusan::all();
        return view('mahasiswa.edit', compact('mahasiswa', 'jurusans'));
    }

    // 5. Menyimpan perubahan data mahasiswa
    public function update(Request $request, $id_mahasiswa)
    {
        $request->validate([
            // Validasi pengecualian NIM agar tidak error saat edit data sendiri
            'nim' => 'required|string|unique:mahasiswa,nim,' . $id_mahasiswa . ',id_mahasiswa',
            'nama' => 'required|string|max:255',
            'id_jurusan' => 'required|exists:jurusan,id_jurusan',
        ]);

        $mahasiswa = Mahasiswa::findOrFail($id_mahasiswa);
        $mahasiswa->update($request->all());

        return redirect()->route('mahasiswa.index')->with('success', 'Data Mahasiswa berhasil diperbarui!');
    }

    // 6. Menghapus data mahasiswa
    public function destroy($id_mahasiswa)
    {
        $mahasiswa = Mahasiswa::findOrFail($id_mahasiswa);
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')->with('success', 'Data Mahasiswa berhasil dihapus!');
    }
}