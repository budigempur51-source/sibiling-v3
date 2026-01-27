<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $table = 'roles';
    
    // PERBAIKAN: Sesuai migration '2025_10_09_195450_create_permission_tables.php'
    // Primary Key tabel roles bawaan Spatie adalah 'id', bukan 'id_role'
    protected $primaryKey = 'id'; 
    
    // PERBAIKAN: Migration membuat kolom created_at & updated_at, jadi timestamps harus true
    public $timestamps = true;

    protected $fillable = [
        'name',
        'guard_name',
    ];
}