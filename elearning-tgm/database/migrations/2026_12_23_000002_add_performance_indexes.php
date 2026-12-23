<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Index tambahan untuk query yang sering dipakai.
 *
 * Ditambahkan secara kondisional: MySQL/TiDB sudah membuat index otomatis
 * untuk foreign key, sedangkan SQLite tidak. Dengan pengecekan ini index
 * tidak pernah tergandakan.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->addIndexIfMissing('absensis', ['pengajaran_id', 'tanggal', 'pertemuan']);
        $this->addIndexIfMissing('pengumpulan_tugas', ['siswa_id']);
        $this->addIndexIfMissing('hasil_kuis', ['siswa_id']);
        $this->addIndexIfMissing('nilai', ['siswa_id']);
    }

    public function down(): void
    {
        $this->dropIndexIfExists('absensis', 'absensis_pengajaran_id_tanggal_pertemuan_index');
        $this->dropIndexIfExists('pengumpulan_tugas', 'pengumpulan_tugas_siswa_id_index');
        $this->dropIndexIfExists('hasil_kuis', 'hasil_kuis_siswa_id_index');
        $this->dropIndexIfExists('nilai', 'nilai_siswa_id_index');
    }

    /** @param array<int, string> $columns */
    private function addIndexIfMissing(string $table, array $columns): void
    {
        if ($this->hasIndexStartingWith($table, $columns)) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($columns) {
            $blueprint->index($columns);
        });
    }

    /** @param array<int, string> $columns */
    private function hasIndexStartingWith(string $table, array $columns): bool
    {
        foreach (Schema::getIndexes($table) as $index) {
            if (array_slice($index['columns'], 0, count($columns)) === $columns) {
                return true;
            }
        }

        return false;
    }

    private function dropIndexIfExists(string $table, string $name): void
    {
        foreach (Schema::getIndexes($table) as $index) {
            if ($index['name'] === $name) {
                Schema::table($table, function (Blueprint $blueprint) use ($name) {
                    $blueprint->dropIndex($name);
                });

                return;
            }
        }
    }
};
