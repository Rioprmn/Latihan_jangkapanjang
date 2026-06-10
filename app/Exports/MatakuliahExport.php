<?php

namespace App\Exports;

use App\Models\Matakuliah;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MatakuliahExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Matakuliah::with('jurusan')
            ->get()
            ->map(function($item) {
                return [
                    $item->id_matakuliah,
                    $item->nama_matakuliah,
                    $item->sks,
                    optional($item->jurusan)->nama_jurusan,
                ];
            });
    }

    public function headings(): array
    {
        return ['ID', 'Nama Matakuliah', 'SKS', 'Jurusan'];
    }
}
