<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Satu baris absensi per siswa per (tanggal + pertemuan), supaya
        // pertemuan berbeda pada tanggal yang sama tidak saling menimpa
        // dan pertemuan lama bisa dibuka/diedit lagi.
        // Index baru ditambahkan lebih dulu karena index lama saat ini
        // dipakai sebagai index foreign key di MySQL.
        Schema::table('absensis', function (Blueprint $table) {
            $table->unique(['pengajaran_id', 'siswa_id', 'tanggal', 'pertemuan']);
        });
        Schema::table('absensis', function (Blueprint $table) {
            $table->dropUnique(['pengajaran_id', 'siswa_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::table('absensis', function (Blueprint $table) {
            $table->unique(['pengajaran_id', 'siswa_id', 'tanggal']);
        });
        Schema::table('absensis', function (Blueprint $table) {
            $table->dropUnique(['pengajaran_id', 'siswa_id', 'tanggal', 'pertemuan']);
        });
    }
};
