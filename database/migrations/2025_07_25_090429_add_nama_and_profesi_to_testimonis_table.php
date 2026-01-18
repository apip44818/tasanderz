<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('testimonis', function (Blueprint $table) {
        $table->string('nama')->after('id');
        $table->string('profesi')->after('nama');
    });
}

public function down()
{
    Schema::table('testimonis', function (Blueprint $table) {
        $table->dropColumn(['nama', 'profesi']);
    });
}

};
