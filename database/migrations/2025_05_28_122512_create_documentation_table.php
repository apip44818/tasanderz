<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('documentation', function (Blueprint $table) {
            $table->id(); // Kolom id untuk primary key
            $table->integer('tahun'); // Kolom tahun untuk menyimpan tahun
            $table->string('path_foto'); // Kolom path_foto untuk menyimpan lokasi foto
            $table->text('deskripsi'); // Kolom deskripsi untuk menyimpan deskripsi
            $table->foreignId('id_kegiatan')->constrained('kegiatan')->onDelete('cascade');
            $table->timestamps(); // untuk mencatat created_at dan updated_at

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documentation');
    }
};
