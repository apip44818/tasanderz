<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
       Schema::create('testimonis', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('profesi');
            $table->text('pesan')->nullable(); // Ini yang kamu maksud sebelumnya
            $table->string('status')->default('pending');
            $table->timestamps();
        });

    }

    /**
     * Kembalikan (hapus) migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimonis');
    }
};
