@extends('layouts.admin')

@section('content')
<div class="card shadow-sm border-0 mx-auto" style="max-width: 600px;">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold text-primary">Edit Data Matakuliah</h5>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('matakuliah.update', $matakuliah->id_matakuliah) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Matakuliah</label>
                <input type="text" class="form-control @error('nama_matakuliah') is-invalid @enderror" name="nama_matakuliah" value="{{ old('nama_matakuliah', $matakuliah->nama_matakuliah) }}" required>
                @error('nama_matakuliah') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Jumlah SKS</label>
                <input type="number" class="form-control @error('sks') is-invalid @enderror" name="sks" value="{{ old('sks', $matakuliah->sks) }}" min="1" max="6" required>
                @error('sks') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="mb-4">
                <label class="form-label fw-semibold">Untuk Jurusan</label>
                <select class="form-select @error('id_jurusan') is-invalid @enderror" name="id_jurusan" required>
                    @foreach($jurusans as $jurusan)
                        <option value="{{ $jurusan->id_jurusan }}" {{ old('id_jurusan', $matakuliah->id_jurusan) == $jurusan->id_jurusan ? 'selected' : '' }}>
                            {{ $jurusan->nama_jurusan }}
                        </option>
                    @endforeach
                </select>
                @error('id_jurusan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('matakuliah.index') }}" class="btn btn-secondary px-4">Batal</a>
                <button type="submit" class="btn btn-warning px-4 text-white">Update Data</button>
            </div>
        </form>
    </div>
</div>
@endsection