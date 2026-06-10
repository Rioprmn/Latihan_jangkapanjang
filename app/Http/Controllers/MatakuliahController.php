<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use App\Models\Jurusan;
use Illuminate\Http\Request;
use App\Exports\MatakuliahExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class MatakuliahController extends Controller
{

public function index(Request $request)
{
    $search = $request->input('search');

    $matakuliahs = Matakuliah::with('jurusan')
        ->when($search, function($query, $search) {
            return $query->where('nama_matakuliah', 'LIKE', "%{$search}%")
                         ->orWhereHas('jurusan', function($q) use ($search) {
                             $q->where('nama_jurusan', 'LIKE', "%{$search}%");
                         });
        })->paginate(5);

    return view('matakuliah.index', compact('matakuliahs', 'search'));
}

    public function create()
    {
        $jurusans = Jurusan::all();
        return view('matakuliah.create', compact('jurusans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_matakuliah' => 'required|string|max:255',
            'sks' => 'required|integer|min:1|max:6', // Validasi SKS agar masuk akal
            'id_jurusan' => 'required|exists:jurusan,id_jurusan',
        ]);

        Matakuliah::create($request->all());

        return redirect()->route('matakuliah.index')->with('success', 'Data Matakuliah berhasil ditambahkan!');
    }

    public function edit($id_matakuliah)
    {
        $matakuliah = Matakuliah::findOrFail($id_matakuliah);
        $jurusans = Jurusan::all();
        return view('matakuliah.edit', compact('matakuliah', 'jurusans'));
    }

    public function update(Request $request, $id_matakuliah)
    {
        $request->validate([
            'nama_matakuliah' => 'required|string|max:255',
            'sks' => 'required|integer|min:1|max:6',
            'id_jurusan' => 'required|exists:jurusan,id_jurusan',
        ]);

        $matakuliah = Matakuliah::findOrFail($id_matakuliah);
        $matakuliah->update($request->all());

        return redirect()->route('matakuliah.index')->with('success', 'Data Matakuliah berhasil diperbarui!');
    }

    public function destroy($id_matakuliah)
    {
        $matakuliah = Matakuliah::findOrFail($id_matakuliah);
        $matakuliah->delete();

        return redirect()->route('matakuliah.index')->with('success', 'Data Matakuliah berhasil dihapus!');
    }

    public function exportExcel()
    {
        return Excel::download(new MatakuliahExport, 'matakuliah.xlsx');
    }

    public function exportPdf()
    {
        $matakuliahs = Matakuliah::with('jurusan')->get();
        $pdf = Pdf::loadView('exports.matakuliah_pdf', compact('matakuliahs'));
        return $pdf->download('matakuliah.pdf');
    }
}