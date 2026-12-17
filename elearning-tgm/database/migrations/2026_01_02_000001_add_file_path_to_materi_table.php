<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('materi', function (Blueprint $table) {
            // Lampiran file materi (opsional). Isi teks tetap disimpan di file_atau_teks.
            $table->string('file_path')->nullable()->after('file_atau_teks');
        });
    }

    public function down(): void
    {
        Schema::table('materi', function (Blueprint $table) {
            $table->dropColumn('file_path');
        });
    }
};
