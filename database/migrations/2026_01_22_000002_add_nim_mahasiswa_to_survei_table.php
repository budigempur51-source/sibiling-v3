<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('survei_kepuasan_mahasiswa', function (Blueprint $table) {
            // Cek dulu biar gak error kalau sudah ada
            if (!Schema::hasColumn('survei_kepuasan_mahasiswa', 'nim_mahasiswa')) {
                // Taruh setelah id_konseling, tipe string (biar aman kalau NIM ada huruf)
                $table->string('nim_mahasiswa', 20)->after('id_konseling')->nullable();
            }
            
            // Jaga-jaga kalau rating_kepuasan belum masuk di migrasi sebelumnya
            if (!Schema::hasColumn('survei_kepuasan_mahasiswa', 'rating_kepuasan')) {
                $table->tinyInteger('rating_kepuasan')->after('nim_mahasiswa')->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('survei_kepuasan_mahasiswa', function (Blueprint $table) {
            if (Schema::hasColumn('survei_kepuasan_mahasiswa', 'nim_mahasiswa')) {
                $table->dropColumn('nim_mahasiswa');
            }
        });
    }
};