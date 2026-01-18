<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documentation', function (Blueprint $table) {
            if (Schema::hasColumn('documentation', 'path_foto')) {
                $table->dropColumn('path_foto');
            }
        });
    }

    public function down(): void
    {
        Schema::table('documentation', function (Blueprint $table) {
            $table->string('path_foto')->nullable();
        });
    }
};
