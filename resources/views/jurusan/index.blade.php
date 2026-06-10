@extends('layouts.admin')

@section('content')
<div class="card shadow-sm mb-4 border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold text-primary">Data Jurusan</h5>
        
        <div class="d-flex">
            <form action="{{ route('jurusan.index') }}" method="GET" class="d-flex me-2">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari jurusan..." value="{{ $search ?? '' }}">
                <button type="submit" class="btn btn-outline-primary btn-sm ms-1">Cari</button>
            </form>
            <a href="{{ route('jurusan.create') }}" class="btn btn-primary btn-sm px-3 me-2">Tambah Data</a>
            <a href="{{ route('jurusan.export.excel') }}" class="btn btn-success btn-sm px-3 me-2">Excel</a>
            <a href="{{ route('jurusan.export.pdf') }}" class="btn btn-secondary btn-sm px-3">PDF</a>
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
                        <th>Nama Jurusan</th>
                        <th>Akreditasi</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jurusans as $index => $jurusan)
                    <tr>
                        <td class="text-center">{{ $jurusans->firstItem() + $index }}</td>
                        <td>{{ $jurusan->nama_jurusan }}</td>
                        <td class="text-center">
                            <span class="badge bg-success">Akreditasi {{ $jurusan->akreditasi }}</span>
                        </td>
                        <td class="text-center">
                            <form action="{{ route('jurusan.destroy', $jurusan->id_jurusan) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                <a href="{{ route('jurusan.edit', $jurusan->id_jurusan) }}" class="btn btn-warning btn-sm text-white">Edit</a>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Data tidak ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 d-flex justify-content-center">
            {{ $jurusans->appends(['search' => $search])->links() }}
        </div>
    </div>
</div>
@endsection