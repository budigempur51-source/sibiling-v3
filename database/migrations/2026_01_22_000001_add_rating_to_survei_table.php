<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('survei_kepuasan_mahasiswa', function (Blueprint $table) {
            // Kita taruh setelah id_konseling biar rapi
            $table->tinyInteger('rating_kepuasan')->after('id_konseling')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('survei_kepuasan_mahasiswa', function (Blueprint $table) {
            $table->dropColumn('rating_kepuasan');
        });
    }
};