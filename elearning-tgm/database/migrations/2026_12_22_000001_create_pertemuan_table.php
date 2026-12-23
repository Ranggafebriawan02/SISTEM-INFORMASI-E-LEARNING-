<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pertemuan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajaran_id')->constrained('pengajaran')->cascadeOnDelete();
            $table->unsignedSmallInteger('nomor');
            $table->string('judul', 150)->nullable();
            $table->timestamps();
            $table->unique(['pengajaran_id', 'nomor']);
        });

        Schema::table('tugas', function (Blueprint $table) {
            $table->unsignedSmallInteger('pertemuan')->nullable();
        });

        Schema::table('kuis', function (Blueprint $table) {
            $table->unsignedSmallInteger('pertemuan')->nullable();
        });

        // Isi daftar pertemuan dari data berjalan (materi & absensi) tanpa menghapus apa pun.
        $dariMateri = DB::table('materi')
            ->select('pengajaran_id', 'pertemuan')
            ->whereNotNull('pertemuan')
            ->distinct()
            ->get();

        $dariAbsensi = DB::table('absensis')
            ->select('pengajaran_id', 'pertemuan')
            ->whereNotNull('pertemuan')
            ->distinct()
            ->get();

        $sekarang = now();
        $baris = $dariMateri->concat($dariAbsensi)
            ->unique(fn ($r) => $r->pengajaran_id . '-' . $r->pertemuan)
            ->map(fn ($r) => [
                'pengajaran_id' => $r->pengajaran_id,
                'nomor' => (int) $r->pertemuan,
                'judul' => null,
                'created_at' => $sekarang,
                'updated_at' => $sekarang,
            ])
            ->values()
            ->all();

        if ($baris !== []) {
            DB::table('pertemuan')->insertOrIgnore($baris);
        }
    }

    public function down(): void
    {
        Schema::table('kuis', function (Blueprint $table) {
            $table->dropColumn('pertemuan');
        });

        Schema::table('tugas', function (Blueprint $table) {
            $table->dropColumn('pertemuan');
        });

        Schema::dropIfExists('pertemuan');
    }
};
