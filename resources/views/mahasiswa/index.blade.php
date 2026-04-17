@extends('layouts.admin')

@section('content')
<div class="card shadow-sm mb-4 border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold text-primary">Data Mahasiswa</h5>
        
        <div class="d-flex">
            <form action="{{ route('mahasiswa.index') }}" method="GET" class="d-flex me-2">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari NIM/Nama..." value="{{ $search ?? '' }}">
                <button type="submit" class="btn btn-outline-primary btn-sm ms-1">Cari</button>
            </form>
            <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary btn-sm px-3">Tambah Data</a>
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
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Jurusan</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mahasiswas as $index => $mhs)
                    <tr>
                        <td class="text-center">{{ $mahasiswas->firstItem() + $index }}</td>
                        <td class="text-center">{{ $mhs->nim }}</td>
                        <td>{{ $mhs->nama }}</td>
                        <td>{{ $mhs->jurusan->nama_jurusan }}</td>
                        <td class="text-center">
                            <form action="{{ route('mahasiswa.destroy', $mhs->id_mahasiswa) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                <a href="{{ route('mahasiswa.edit', $mhs->id_mahasiswa) }}" class="btn btn-warning btn-sm text-white">Edit</a>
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
            {{ $mahasiswas->appends(['search' => $search])->links() }}
        </div>
    </div>
</div>
@endsection