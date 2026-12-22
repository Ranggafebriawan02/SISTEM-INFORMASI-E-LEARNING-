<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            $table->string('no_hp', 20)->nullable()->after('jenis_kelamin');
            $table->string('alamat', 255)->nullable()->after('no_hp');
        });

        Schema::table('guru', function (Blueprint $table) {
            $table->string('no_hp', 20)->nullable()->after('nip');
        });
    }

    public function down(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            $table->dropColumn(['no_hp', 'alamat']);
        });

        Schema::table('guru', function (Blueprint $table) {
            $table->dropColumn('no_hp');
        });
    }
};
