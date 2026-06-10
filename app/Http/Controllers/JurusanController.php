<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;
use App\Exports\JurusanExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class JurusanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
$jurusans = Jurusan::when($search, function($query, $search) {
        return $query->where('nama_jurusan', 'LIKE', "%{$search}%")
                     ->orWhere('akreditasi', 'LIKE', "%{$search}%");
    })->paginate(5);

    return view('jurusan.index', compact('jurusans', 'search'));
    }

    public function create()
    {
        return view('jurusan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jurusan' => 'required|string|max:255',
            'akreditasi' => 'required|string|max:10',
        ]);

        Jurusan::create($request->all());

        return redirect()->route('jurusan.index')->with('success', 'Data Jurusan berhasil ditambahkan!');
    }

    public function edit($id_jurusan)
    {
        $jurusan = Jurusan::findOrFail($id_jurusan);
        return view('jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, $id_jurusan)
    {
        $request->validate([
            'nama_jurusan' => 'required|string|max:255',
            'akreditasi' => 'required|string|max:10',
        ]);

        $jurusan = Jurusan::findOrFail($id_jurusan);
        $jurusan->update($request->all());

        return redirect()->route('jurusan.index')->with('success', 'Data Jurusan berhasil diperbarui!');
    }

    public function destroy($id_jurusan)
    {
        $jurusan = Jurusan::findOrFail($id_jurusan);
        $jurusan->delete();

        return redirect()->route('jurusan.index')->with('success', 'Data Jurusan berhasil dihapus!');
    }

    public function exportExcel()
    {
        return Excel::download(new JurusanExport, 'jurusan.xlsx');
    }

    public function exportPdf()
    {
        $jurusans = Jurusan::all();
        $pdf = Pdf::loadView('exports.jurusan_pdf', compact('jurusans'));
        return $pdf->download('jurusan.pdf');
    }
}