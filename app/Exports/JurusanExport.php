<?php

namespace App\Exports;

use App\Models\Jurusan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class JurusanExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Jurusan::select('id_jurusan', 'nama_jurusan', 'akreditasi')->get();
    }

    public function headings(): array
    {
        return ['ID', 'Nama Jurusan', 'Akreditasi'];
    }
}
