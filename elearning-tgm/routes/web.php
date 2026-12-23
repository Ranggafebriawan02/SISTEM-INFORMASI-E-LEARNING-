<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

// Halaman Login Tunggal
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::post('/tahun-ajaran', [AdminController::class, 'storeTahunAjaran'])->name('tahunAjaran.store');
    Route::post('/tahun-ajaran/{tahunAjaran}/aktifkan', [AdminController::class, 'aktifkanTahunAjaran'])->name('tahunAjaran.aktifkan');
    Route::delete('/tahun-ajaran/{tahunAjaran}', [AdminController::class, 'destroyTahunAjaran'])->name('tahunAjaran.destroy');

    Route::post('/guru', [AdminController::class, 'storeGuru'])->name('guru.store');
    Route::put('/guru/{guru}', [AdminController::class, 'updateGuru'])->name('guru.update');
    Route::delete('/guru/{guru}', [AdminController::class, 'destroyGuru'])->name('guru.destroy');

    Route::get('/siswa/cari', [AdminController::class, 'cariSiswa'])->name('siswa.cari');
    Route::post('/siswa', [AdminController::class, 'storeSiswa'])->name('siswa.store');
    Route::put('/siswa/{siswa}', [AdminController::class, 'updateSiswa'])->name('siswa.update');
    Route::delete('/siswa/{siswa}', [AdminController::class, 'destroySiswa'])->name('siswa.destroy');

    Route::post('/kelas', [AdminController::class, 'storeKelas'])->name('kelas.store');
    Route::put('/kelas/{kelas}', [AdminController::class, 'updateKelas'])->name('kelas.update');
    Route::post('/kelas/{kelas}/wali', [AdminController::class, 'updateWaliKelas'])->name('kelas.wali');
    Route::delete('/kelas/{kelas}', [AdminController::class, 'destroyKelas'])->name('kelas.destroy');

    Route::post('/mapel', [AdminController::class, 'storeMapel'])->name('mapel.store');
    Route::post('/mapel/{mapel}', [AdminController::class, 'updateMapel'])->name('mapel.update');
    Route::delete('/mapel/{mapel}', [AdminController::class, 'destroyMapel'])->name('mapel.destroy');

    Route::post('/pengajaran', [AdminController::class, 'storePengajaran'])->name('pengajaran.store');
    Route::delete('/pengajaran/{pengajaran}', [AdminController::class, 'destroyPengajaran'])->name('pengajaran.destroy');

    Route::get('/users/cari', [AdminController::class, 'cariUser'])->name('users.cari');
    Route::post('/users/{user}/reset-password', [AdminController::class, 'resetPassword'])->name('users.resetPassword');
    Route::patch('/profil', [AdminController::class, 'updateProfil'])->name('profil.update');
    Route::put('/password', [AdminController::class, 'updatePassword'])->name('password.update');
});

// Rute Guru
Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [GuruController::class, 'dashboard'])->name('dashboard');
    Route::post('/materi', [GuruController::class, 'storeMateri'])->name('materi.store');
    Route::put('/materi/{materi}', [GuruController::class, 'updateMateri'])->name('materi.update');
    Route::delete('/materi/{materi}', [GuruController::class, 'destroyMateri'])->name('materi.destroy');
    Route::post('/tugas', [GuruController::class, 'storeTugas'])->name('tugas.store');
    Route::put('/tugas/{tugas}', [GuruController::class, 'updateTugas'])->name('tugas.update');
    Route::delete('/tugas/{tugas}', [GuruController::class, 'destroyTugas'])->name('tugas.destroy');
    Route::post('/pengumpulan/{pengumpulan}/nilai', [GuruController::class, 'nilaiPengumpulan'])->name('pengumpulan.nilai');

    Route::post('/pertemuan', [GuruController::class, 'storePertemuan'])->name('pertemuan.store');
    Route::put('/pertemuan/{pertemuan}', [GuruController::class, 'updatePertemuan'])->name('pertemuan.update');
    Route::delete('/pertemuan/{pertemuan}', [GuruController::class, 'destroyPertemuan'])->name('pertemuan.destroy');

    Route::post('/bank-soal', [GuruController::class, 'storeBankSoal'])->name('bankSoal.store');
    Route::delete('/bank-soal/{bankSoal}', [GuruController::class, 'destroyBankSoal'])->name('bankSoal.destroy');

    Route::post('/kuis', [GuruController::class, 'storeKuis'])->name('kuis.store');
    Route::put('/kuis/{kuis}', [GuruController::class, 'updateKuis'])->name('kuis.update');
    Route::delete('/kuis/{kuis}', [GuruController::class, 'destroyKuis'])->name('kuis.destroy');
    Route::post('/kuis/{kuis}/soal', [GuruController::class, 'storeSoalKuis'])->name('kuis.soal.store');
    Route::delete('/kuis-soal/{soalKuis}', [GuruController::class, 'destroySoalKuis'])->name('kuis.soal.destroy');

    Route::post('/nilai', [GuruController::class, 'storeNilai'])->name('nilai.store');
    Route::get('/rekap/export', [GuruController::class, 'exportRekap'])->name('rekap.export');
    Route::get('/rekap-wali/export', [GuruController::class, 'exportRekapWali'])->name('rekapWali.export');
    Route::get('/rapor/{siswa}', [GuruController::class, 'showRapor'])->name('rapor.show');

    Route::post('/remedial', [GuruController::class, 'storeRemedial'])->name('remedial.store');
    Route::post('/remedial/{remedial}/nilai', [GuruController::class, 'nilaiRemedial'])->name('remedial.nilai');

    Route::post('/absensi', [GuruController::class, 'storeAbsensi'])->name('absensi.store');

    Route::patch('/profil', [GuruController::class, 'updateProfil'])->name('profil.update');
    Route::put('/password', [GuruController::class, 'updatePassword'])->name('password.update');
});

// Rute Siswa
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaController::class, 'dashboard'])->name('dashboard');
    Route::post('/tugas/{tugas}/kumpul', [SiswaController::class, 'kumpulTugas'])->name('tugas.kumpul');
    Route::delete('/tugas/{tugas}/pengumpulan', [SiswaController::class, 'hapusPengumpulan'])->name('tugas.hapusPengumpulan');
    Route::get('/kuis/{kuis}', [SiswaController::class, 'showKuis'])->name('kuis.show');
    Route::post('/kuis/{kuis}/submit', [SiswaController::class, 'submitKuis'])->name('kuis.submit');
    Route::post('/remedial/{remedial}/kumpul', [SiswaController::class, 'kumpulRemedial'])->name('remedial.kumpul');
    Route::get('/rapor', [SiswaController::class, 'showRapor'])->name('rapor.show');
    Route::patch('/profil', [SiswaController::class, 'updateProfil'])->name('profil.update');
    Route::put('/password', [SiswaController::class, 'updatePassword'])->name('password.update');
});
