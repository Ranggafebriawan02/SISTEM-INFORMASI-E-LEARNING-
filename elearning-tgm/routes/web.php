<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ElearningController;

Route::get('/', [ElearningController::class, 'index'])->name('home');
Route::post('/login', [ElearningController::class, 'login'])->name('login');
Route::post('/logout', [ElearningController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    // Unduh lampiran (materi / jawaban tugas / jawaban remedial) — hak akses dicek di controller
    Route::get('/unduh/{tipe}/{id}', [ElearningController::class, 'unduhFile'])->whereNumber('id')->name('unduh.file');

    // Siswa
    Route::post('/siswa/baca-materi', [ElearningController::class, 'tandaiBacaMateri'])->name('siswa.bacaMateri');
    Route::post('/siswa/kumpul-tugas', [ElearningController::class, 'kumpulTugas'])->name('siswa.kumpulTugas');
    Route::post('/siswa/submit-kuis', [ElearningController::class, 'submitKuis'])->name('siswa.submitKuis');
    Route::post('/siswa/kumpul-remedial', [ElearningController::class, 'kumpulRemedial'])->name('siswa.kumpulRemedial');

    // Guru
    Route::post('/guru/tambah-materi', [ElearningController::class, 'tambahMateri'])->name('guru.tambahMateri');
    Route::post('/guru/hapus-materi', [ElearningController::class, 'hapusMateri'])->name('guru.hapusMateri');
    Route::post('/guru/tambah-tugas', [ElearningController::class, 'tambahTugas'])->name('guru.tambahTugas');
    Route::post('/guru/hapus-tugas', [ElearningController::class, 'hapusTugas'])->name('guru.hapusTugas');
    Route::post('/guru/tambah-soal-tugas', [ElearningController::class, 'tambahSoalTugas'])->name('guru.tambahSoalTugas');
    Route::post('/guru/hapus-soal-tugas', [ElearningController::class, 'hapusSoalTugas'])->name('guru.hapusSoalTugas');
    Route::post('/guru/nilai-tugas', [ElearningController::class, 'nilaiTugas'])->name('guru.nilaiTugas');
    Route::post('/guru/tambah-kuis', [ElearningController::class, 'tambahKuis'])->name('guru.tambahKuis');
    Route::post('/guru/hapus-kuis', [ElearningController::class, 'hapusKuis'])->name('guru.hapusKuis');
    Route::post('/guru/update-kkm', [ElearningController::class, 'updateKkm'])->name('guru.updateKkm');
    Route::post('/guru/beri-remedial', [ElearningController::class, 'beriRemedial'])->name('guru.beriRemedial');
    Route::post('/guru/nilai-remedial', [ElearningController::class, 'nilaiRemedial'])->name('guru.nilaiRemedial');
    Route::get('/guru/ekspor-nilai', [ElearningController::class, 'eksporNilai'])->name('guru.eksporNilai');

    // Admin
    Route::post('/admin/tambah-siswa', [ElearningController::class, 'adminTambahSiswa'])->name('admin.tambahSiswa');
    Route::post('/admin/tambah-guru', [ElearningController::class, 'adminTambahGuru'])->name('admin.tambahGuru');
    Route::post('/admin/tambah-kelas', [ElearningController::class, 'adminTambahKelas'])->name('admin.tambahKelas');
    Route::post('/admin/tambah-mapel', [ElearningController::class, 'adminTambahMapel'])->name('admin.tambahMapel');
    Route::post('/admin/tambah-pengampu', [ElearningController::class, 'adminTambahPengampu'])->name('admin.tambahPengampu');
    Route::post('/admin/tambah-tahun-ajaran', [ElearningController::class, 'adminTambahTahunAjaran'])->name('admin.tambahTahunAjaran');
    Route::post('/admin/aktifkan-tahun-ajaran', [ElearningController::class, 'adminAktifkanTahunAjaran'])->name('admin.aktifkanTahunAjaran');
});
