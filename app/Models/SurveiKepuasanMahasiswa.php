<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveiKepuasanMahasiswa extends Model
{
    use HasFactory;

    protected $table = 'survei_kepuasan_mahasiswa';
    protected $primaryKey = 'id_survei';

    protected $fillable = [
        'id_konseling',
        'nim_mahasiswa',   // <--- WAJIB ADA (Sesuai perbaikan kita)
        'rating_kepuasan', // <--- WAJIB ADA
        'pemahaman_baru',
        'perasaan',
        'tindakan',
        'tanggung_jawab',
    ];

    /**
     * Relasi balik ke Konseling
     */
    public function konseling()
    {
        return $this->belongsTo(Konseling::class, 'id_konseling', 'id_konseling');
    }

    /**
     * Relasi ke Mahasiswa
     */
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim_mahasiswa', 'nim');
    }
}