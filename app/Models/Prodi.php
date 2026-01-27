<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    use HasFactory;

    protected $table = 'prodi';
    protected $primaryKey = 'id_prodi';
    public $incrementing = false;
    protected $keyType = 'string';

    // SESUAIKAN DENGAN KOLOM DATABASE ASLI
    protected $fillable = [
        'id_prodi',
        'kode_reg_prodi',
        'kode_fak',
        'id_jenj_didik',
        'nm_prodi',       // SEBELUMNYA 'nama_prodi' (SALAH)
        'nm_sing_prodi',
        'nm_intl_prodi',
        'email',
        'website'
    ];

    public function mahasiswa()
    {
        return $this->hasMany(Mahasiswa::class, 'id_prodi', 'id_prodi');
    }
}