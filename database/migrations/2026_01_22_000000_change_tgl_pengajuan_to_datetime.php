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
        Schema::table('konseling', function (Blueprint $table) {
            // Kita ubah tipe datanya jadi DATETIME agar jam tersimpan
            // Pastikan kamu sudah install doctrine/dbal jika error (composer require doctrine/dbal)
            // Tapi di Laravel 11/12 biasanya sudah native.
            $table->dateTime('tgl_pengajuan')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('konseling', function (Blueprint $table) {
            $table->date('tgl_pengajuan')->change();
        });
    }
};