@extends('layouts.admin')

@section('content')
<div class="card shadow-sm mb-4 border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold text-primary">Data Matakuliah</h5>
        
        <div class="d-flex">
            <form action="{{ route('matakuliah.index') }}" method="GET" class="d-flex me-2">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari matakuliah..." value="{{ $search ?? '' }}">
                <button type="submit" class="btn btn-outline-primary btn-sm ms-1">Cari</button>
            </form>
            <a href="{{ route('matakuliah.create') }}" class="btn btn-primary btn-sm px-3 me-2">Tambah Data</a>
            <a href="{{ route('matakuliah.export.excel') }}" class="btn btn-success btn-sm px-3 me-2">Excel</a>
            <a href="{{ route('matakuliah.export.pdf') }}" class="btn btn-secondary btn-sm px-3">PDF</a>
        </div>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th>Matakuliah</th>
                        <th width="10%">SKS</th>
                        <th>Jurusan</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($matakuliahs as $index => $mk)
                    <tr>
                        <td class="text-center">{{ $matakuliahs->firstItem() + $index }}</td>
                        <td>{{ $mk->nama_matakuliah }}</td>
                        <td class="text-center"><span class="badge bg-info text-dark">{{ $mk->sks }}</span></td>
                        <td>{{ $mk->jurusan->nama_jurusan }}</td>
                        <td class="text-center">
                            <form action="{{ route('matakuliah.destroy', $mk->id_matakuliah) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                <a href="{{ route('matakuliah.edit', $mk->id_matakuliah) }}" class="btn btn-warning btn-sm text-white">Edit</a>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Data tidak ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 d-flex justify-content-center">
            {{ $matakuliahs->appends(['search' => $search])->links() }}
        </div>
    </div>
</div>
@endsection