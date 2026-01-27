<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa';
    protected $primaryKey = 'nim';
    
    // NIM itu string & tidak auto-increment
    public $incrementing = false;
    protected $keyType = 'string';

    protected $guarded = []; 

    /**
     * THE AUTOMATION LOGIC
     * Otomatis memberikan role 'dosen_pembimbing' ke User Dosen
     * saat Mahasiswa di-assign ke dosen tersebut.
     */
    protected static function booted()
    {
        static::saved(function ($mahasiswa) {
            // Cek jika ada email dosen wali
            if (!empty($mahasiswa->id_dosen_wali)) {
                // Cari User berdasarkan email dosen wali
                $userDosen = User::where('email', $mahasiswa->id_dosen_wali)->first();

                // Jika User ditemukan dan belum punya role, kasih role-nya
                if ($userDosen && !$userDosen->hasRole('dosen_pembimbing')) {
                    $userDosen->assignRole('dosen_pembimbing');
                }
            }
        });
    }

    // Relasi ke User (Akun Login)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'email', 'email');
    }

    // RELASI UTAMA: Ke Prodi
    public function prodi(): BelongsTo
    {
        return $this->belongsTo(Prodi::class, 'id_prodi', 'id_prodi');
    }

    // Relasi ke Dosen Wali (PA)
    public function dosenWali(): BelongsTo
    {
        // Menggunakan 'email_dos' sebagai foreign key di tabel dosen
        return $this->belongsTo(Dosen::class, 'id_dosen_wali', 'email_dos');
    }
}