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
            // Mengubah tipe data kolom id_dosen_wali menjadi string
            // agar bisa menampung Email atau NIDN
            $table->string('id_dosen_wali')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('konseling', function (Blueprint $table) {
            /**
             * [FIX ERROR ROLLBACK]
             * Masalah: Data di database sudah berisi STRING (Email: khairuman18@bbg.ac.id).
             * Jika kita paksa ubah balik ke integer ($table->integer(...)->change()), MySQL akan crash
             * karena Email tidak bisa dikonversi jadi Angka.
             * * Solusi: Di function down(), kita biarkan saja tetap STRING.
             * Ini aman karena tujuan akhirnya kita memang mau pakai String.
             */
            
            // KITA HAPUS/KOMENTAR BARIS INI (YANG BIKIN ERROR):
            // $table->unsignedBigInteger('id_dosen_wali')->nullable()->change();

            // KITA GANTI DENGAN INI (TETAP STRING):
            $table->string('id_dosen_wali')->nullable()->change();
        });
    }
};