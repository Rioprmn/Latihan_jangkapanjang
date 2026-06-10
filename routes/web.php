<?php
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('jurusan', JurusanController::class);
    Route::get('jurusan/export/excel', [JurusanController::class, 'exportExcel'])->name('jurusan.export.excel');
    Route::get('jurusan/export/pdf', [JurusanController::class, 'exportPdf'])->name('jurusan.export.pdf');
    Route::resource('mahasiswa', MahasiswaController::class);
    Route::resource('matakuliah', MatakuliahController::class);
    Route::get('matakuliah/export/excel', [MatakuliahController::class, 'exportExcel'])->name('matakuliah.export.excel');
    Route::get('matakuliah/export/pdf', [MatakuliahController::class, 'exportPdf'])->name('matakuliah.export.pdf');
});

require __DIR__.'/auth.php';
