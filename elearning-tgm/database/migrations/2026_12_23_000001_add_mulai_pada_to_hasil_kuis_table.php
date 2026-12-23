<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hasil_kuis', function (Blueprint $table) {
            if (!Schema::hasColumn('hasil_kuis', 'mulai_pada')) {
                $table->timestamp('mulai_pada')->nullable()->after('jawaban_json');
            }
        });
    }

    public function down(): void
    {
        Schema::table('hasil_kuis', function (Blueprint $table) {
            if (Schema::hasColumn('hasil_kuis', 'mulai_pada')) {
                $table->dropColumn('mulai_pada');
            }
        });
    }
};
