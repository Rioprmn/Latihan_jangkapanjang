@extends('layouts.admin')

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body py-4">
        <h4 class="fw-bold text-primary mb-2">Selamat Datang, {{ Auth::user()->name }}! 👋</h4>
        <p class="text-muted mb-0">Anda telah berhasil login. Silakan kelola data Sistem Akademik melalui menu di atas atau pintasan di bawah ini.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white shadow-sm border-0 h-100">
            <div class="card-body text-center py-4">
                <h5 class="fw-bold mb-3">Data Jurusan</h5>
                <a href="{{ route('jurusan.index') }}" class="btn btn-light btn-sm fw-semibold px-4 rounded-pill">Kelola Jurusan</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card bg-success text-white shadow-sm border-0 h-100">
            <div class="card-body text-center py-4">
                <h5 class="fw-bold mb-3">Data Mahasiswa</h5>
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-light btn-sm fw-semibold px-4 rounded-pill">Kelola Mahasiswa</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card bg-info text-white shadow-sm border-0 h-100">
            <div class="card-body text-center py-4">
                <h5 class="fw-bold mb-3">Data Matakuliah</h5>
                <a href="{{ route('matakuliah.index') }}" class="btn btn-light btn-sm fw-semibold px-4 rounded-pill">Kelola Matakuliah</a>
            </div>
        </div>
    </div>
</div>
@endsection