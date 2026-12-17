<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah kolom role & username pada tabel users bawaan Laravel
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->unique()->after('id');
            $table->enum('role', ['admin', 'guru', 'siswa'])->default('siswa')->after('password');
        });

        Schema::create('guru', function (Blueprint $table) {
            $table->id('id_guru');
            $table->foreignId('id_user')->constrained('users')->onDelete('cascade');
            $table->string('kode_guru', 10)->unique();
            $table->string('nama_guru', 100);
            $table->string('tugas_tambahan', 100)->nullable();
            $table->timestamps();
        });

        Schema::create('kelas', function (Blueprint $table) {
            $table->id('id_kelas');
            $table->string('nama_kelas', 20)->unique();
            $table->foreignId('id_wali_kelas')->nullable()->constrained('guru', 'id_guru')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('siswa', function (Blueprint $table) {
            $table->id('id_siswa');
            $table->foreignId('id_user')->constrained('users')->onDelete('cascade');
            $table->foreignId('id_kelas')->constrained('kelas', 'id_kelas')->onDelete('restrict');
            $table->string('nis', 20)->unique();
            $table->string('nama_siswa', 100);
            $table->timestamps();
        });

        Schema::create('mata_pelajaran', function (Blueprint $table) {
            $table->id('id_mapel');
            $table->string('nama_mapel', 100)->unique();
            $table->integer('kkm_default')->default(75);
            $table->timestamps();
        });

        Schema::create('tahun_ajaran', function (Blueprint $table) {
            $table->id('id_tahun_ajaran');
            $table->string('tahun_ajaran', 20);
            $table->enum('semester', ['Ganjil', 'Genap']);
            $table->boolean('is_active')->default(false);
            $table->timestamps();
            $table->unique(['tahun_ajaran', 'semester']);
        });

        Schema::create('pengampu_mapel', function (Blueprint $table) {
            $table->id('id_pengampu');
            $table->foreignId('id_guru')->constrained('guru', 'id_guru')->onDelete('cascade');
            $table->foreignId('id_mapel')->constrained('mata_pelajaran', 'id_mapel')->onDelete('cascade');
            $table->foreignId('id_kelas')->constrained('kelas', 'id_kelas')->onDelete('cascade');
            $table->foreignId('id_tahun_ajaran')->constrained('tahun_ajaran', 'id_tahun_ajaran')->onDelete('cascade');
            $table->integer('kkm')->default(75);
            $table->timestamps();
            $table->unique(['id_guru', 'id_mapel', 'id_kelas', 'id_tahun_ajaran'], 'unique_pengampu_periode');
        });

        Schema::create('materi', function (Blueprint $table) {
            $table->id('id_materi');
            $table->foreignId('id_pengampu')->constrained('pengampu_mapel', 'id_pengampu')->onDelete('cascade');
            $table->string('judul', 150);
            $table->text('file_atau_teks');
            $table->timestamp('tanggal_upload')->useCurrent();
            $table->timestamps();
        });

        Schema::create('progres_materi', function (Blueprint $table) {
            $table->id('id_progres');
            $table->foreignId('id_materi')->constrained('materi', 'id_materi')->onDelete('cascade');
            $table->foreignId('id_siswa')->constrained('siswa', 'id_siswa')->onDelete('cascade');
            $table->enum('status_baca', ['belum', 'sudah'])->default('belum');
            $table->timestamp('waktu_baca')->nullable();
            $table->timestamps();
            $table->unique(['id_materi', 'id_siswa']);
        });

        Schema::create('tugas', function (Blueprint $table) {
            $table->id('id_tugas');
            $table->foreignId('id_pengampu')->constrained('pengampu_mapel', 'id_pengampu')->onDelete('cascade');
            $table->string('judul', 150);
            $table->text('deskripsi')->nullable();
            $table->dateTime('deadline');
            $table->timestamps();
        });

        Schema::create('pengumpulan_tugas', function (Blueprint $table) {
            $table->id('id_pengumpulan');
            $table->foreignId('id_tugas')->constrained('tugas', 'id_tugas')->onDelete('cascade');
            $table->foreignId('id_siswa')->constrained('siswa', 'id_siswa')->onDelete('cascade');
            $table->string('file_jawaban', 255);
            $table->decimal('nilai', 5, 2)->nullable();
            $table->enum('status', ['terkumpul', 'dinilai', 'terlambat'])->default('terkumpul');
            $table->timestamp('tanggal_kumpul')->useCurrent();
            $table->timestamps();
            $table->unique(['id_tugas', 'id_siswa']);
        });

        Schema::create('kuis', function (Blueprint $table) {
            $table->id('id_kuis');
            $table->foreignId('id_pengampu')->constrained('pengampu_mapel', 'id_pengampu')->onDelete('cascade');
            $table->string('judul', 150);
            $table->dateTime('tanggal');
            $table->timestamps();
        });

        Schema::create('soal_kuis', function (Blueprint $table) {
            $table->id('id_soal');
            $table->foreignId('id_kuis')->constrained('kuis', 'id_kuis')->onDelete('cascade');
            $table->text('pertanyaan');
            $table->string('opsi_a', 255);
            $table->string('opsi_b', 255);
            $table->string('opsi_c', 255);
            $table->string('opsi_d', 255);
            $table->enum('kunci_jawaban', ['A', 'B', 'C', 'D']);
            $table->timestamps();
        });

        Schema::create('hasil_kuis', function (Blueprint $table) {
            $table->id('id_hasil');
            $table->foreignId('id_kuis')->constrained('kuis', 'id_kuis')->onDelete('cascade');
            $table->foreignId('id_siswa')->constrained('siswa', 'id_siswa')->onDelete('cascade');
            $table->decimal('skor_otomatis', 5, 2);
            $table->timestamp('tanggal_selesai')->useCurrent();
            $table->timestamps();
            $table->unique(['id_kuis', 'id_siswa']);
        });

        Schema::create('rekap_nilai', function (Blueprint $table) {
            $table->id('id_rekap');
            $table->foreignId('id_siswa')->constrained('siswa', 'id_siswa')->onDelete('cascade');
            $table->foreignId('id_pengampu')->constrained('pengampu_mapel', 'id_pengampu')->onDelete('cascade');
            $table->decimal('rata_tugas', 5, 2)->default(0);
            $table->decimal('rata_kuis', 5, 2)->default(0);
            $table->decimal('nilai_akhir', 5, 2)->default(0);
            $table->enum('status_tuntas', ['tuntas', 'wajib_remedial'])->default('tuntas');
            $table->timestamps();
            $table->unique(['id_siswa', 'id_pengampu']);
        });

        Schema::create('remedial', function (Blueprint $table) {
            $table->id('id_remedial');
            $table->foreignId('id_rekap')->constrained('rekap_nilai', 'id_rekap')->onDelete('cascade');
            $table->text('tugas_remedial');
            $table->string('file_jawaban', 255)->nullable();
            $table->decimal('nilai_remedial', 5, 2)->nullable();
            $table->enum('status', ['ditugaskan', 'dikumpulkan', 'selesai'])->default('ditugaskan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('remedial');
        Schema::dropIfExists('rekap_nilai');
        Schema::dropIfExists('hasil_kuis');
        Schema::dropIfExists('soal_kuis');
        Schema::dropIfExists('kuis');
        Schema::dropIfExists('pengumpulan_tugas');
        Schema::dropIfExists('tugas');
        Schema::dropIfExists('progres_materi');
        Schema::dropIfExists('materi');
        Schema::dropIfExists('pengampu_mapel');
        Schema::dropIfExists('tahun_ajaran');
        Schema::dropIfExists('mata_pelajaran');
        Schema::dropIfExists('siswa');
        Schema::dropIfExists('kelas');
        Schema::dropIfExists('guru');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'role']);
        });
    }
};
