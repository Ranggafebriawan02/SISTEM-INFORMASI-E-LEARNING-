<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username', 50)->unique()->after('id');
            }
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['admin', 'guru', 'siswa'])->default('siswa')->after('password');
            }
        });

        Schema::create('tahun_ajaran', function (Blueprint $table) {
            $table->id();
            $table->string('tahun', 20);
            $table->enum('semester', ['Ganjil', 'Genap']);
            $table->boolean('is_active')->default(false);
            $table->timestamps();
            $table->unique(['tahun', 'semester']);
        });

        Schema::create('guru', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('kode_guru', 20)->unique();
            $table->string('nama', 100);
            $table->string('nip', 30)->nullable();
            $table->text('tugas_tambahan')->nullable();
            $table->timestamps();
        });

        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelas', 20)->unique();
            $table->enum('tingkat', ['X', 'XI', 'XII']);
            $table->foreignId('wali_kelas_id')->nullable()->constrained('guru')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('kelas_id')->constrained('kelas')->restrictOnDelete();
            $table->string('nis', 30)->unique();
            $table->string('nama', 100);
            $table->enum('jenis_kelamin', ['L', 'P'])->default('L');
            $table->timestamps();
        });

        Schema::create('mapel', function (Blueprint $table) {
            $table->id();
            $table->string('nama_mapel', 100)->unique();
            $table->integer('kkm')->default(75);
            $table->boolean('aktif_elearning')->default(false);
            $table->timestamps();
        });

        Schema::create('pengajaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guru_id')->constrained('guru')->cascadeOnDelete();
            $table->foreignId('mapel_id')->constrained('mapel')->cascadeOnDelete();
            $table->foreignId('kelas_id')->nullable()->constrained('kelas')->cascadeOnDelete();
            $table->foreignId('tahun_ajaran_id')->nullable()->constrained('tahun_ajaran')->cascadeOnDelete();
            $table->integer('kkm')->default(75);
            $table->timestamps();
            $table->unique(['guru_id', 'mapel_id', 'kelas_id', 'tahun_ajaran_id'], 'pengajaran_unique');
        });

        Schema::create('materi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajaran_id')->constrained('pengajaran')->cascadeOnDelete();
            $table->integer('pertemuan')->default(1);
            $table->string('judul', 150);
            $table->text('deskripsi')->nullable();
            $table->string('file_path', 255)->nullable();
            $table->string('tautan', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('tugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajaran_id')->constrained('pengajaran')->cascadeOnDelete();
            $table->string('judul', 150);
            $table->text('deskripsi')->nullable();
            $table->string('lampiran', 255)->nullable();
            $table->dateTime('batas_waktu');
            $table->timestamps();
        });

        Schema::create('pengumpulan_tugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tugas_id')->constrained('tugas')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->string('file_path', 255);
            $table->enum('status', ['tepat_waktu', 'terlambat'])->default('tepat_waktu');
            $table->decimal('nilai', 5, 2)->nullable();
            $table->text('komentar')->nullable();
            $table->timestamp('dikumpulkan_pada')->useCurrent();
            $table->timestamps();
            $table->unique(['tugas_id', 'siswa_id']);
        });

        Schema::create('bank_soal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guru_id')->constrained('guru')->cascadeOnDelete();
            $table->foreignId('mapel_id')->constrained('mapel')->cascadeOnDelete();
            $table->enum('jenis', ['pilihan_ganda', 'isian_singkat'])->default('pilihan_ganda');
            $table->text('pertanyaan');
            $table->string('opsi_a', 255)->nullable();
            $table->string('opsi_b', 255)->nullable();
            $table->string('opsi_c', 255)->nullable();
            $table->string('opsi_d', 255)->nullable();
            $table->string('kunci_jawaban', 255);
            $table->timestamps();
        });

        Schema::create('kuis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajaran_id')->constrained('pengajaran')->cascadeOnDelete();
            $table->string('judul', 150);
            $table->integer('durasi_menit')->default(30);
            $table->dateTime('jadwal_mulai');
            $table->dateTime('jadwal_selesai');
            $table->timestamps();
        });

        Schema::create('soal_kuis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kuis_id')->constrained('kuis')->cascadeOnDelete();
            $table->foreignId('bank_soal_id')->constrained('bank_soal')->cascadeOnDelete();
            $table->integer('bobot')->default(10);
            $table->timestamps();
            $table->unique(['kuis_id', 'bank_soal_id']);
        });

        Schema::create('hasil_kuis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kuis_id')->constrained('kuis')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->json('jawaban_json')->nullable();
            $table->decimal('skor', 5, 2)->default(0);
            $table->timestamp('selesai_pada')->nullable();
            $table->timestamps();
            $table->unique(['kuis_id', 'siswa_id']);
        });

        Schema::create('nilai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajaran_id')->constrained('pengajaran')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $table->decimal('nilai_tugas_luring', 5, 2)->nullable();
            $table->decimal('nilai_uts', 5, 2)->nullable();
            $table->decimal('nilai_uas', 5, 2)->nullable();
            $table->decimal('nilai_akhir', 5, 2)->default(0);
            $table->timestamps();
            $table->unique(['pengajaran_id', 'siswa_id']);
        });

        Schema::create('remedial', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nilai_id')->constrained('nilai')->cascadeOnDelete();
            $table->text('tugas_remedial');
            $table->string('file_jawaban', 255)->nullable();
            $table->decimal('nilai_remedial', 5, 2)->nullable();
            $table->enum('status', ['ditugaskan', 'dikumpulkan', 'selesai'])->default('ditugaskan');
            $table->timestamps();
        });

        Schema::create('pengumuman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('kelas_id')->nullable()->constrained('kelas')->cascadeOnDelete();
            $table->string('judul', 150);
            $table->text('isi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumuman');
        Schema::dropIfExists('remedial');
        Schema::dropIfExists('nilai');
        Schema::dropIfExists('hasil_kuis');
        Schema::dropIfExists('soal_kuis');
        Schema::dropIfExists('kuis');
        Schema::dropIfExists('bank_soal');
        Schema::dropIfExists('pengumpulan_tugas');
        Schema::dropIfExists('tugas');
        Schema::dropIfExists('materi');
        Schema::dropIfExists('pengajaran');
        Schema::dropIfExists('mapel');
        Schema::dropIfExists('siswa');
        Schema::dropIfExists('kelas');
        Schema::dropIfExists('guru');
        Schema::dropIfExists('tahun_ajaran');
    }
};
