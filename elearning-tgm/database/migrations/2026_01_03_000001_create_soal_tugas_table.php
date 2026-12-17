<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('soal_tugas', function (Blueprint $table) {
            $table->id('id_soal_tugas');
            $table->foreignId('id_tugas')->constrained('tugas', 'id_tugas')->onDelete('cascade');
            $table->text('pertanyaan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('soal_tugas');
    }
};
