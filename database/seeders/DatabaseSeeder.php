<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('🚀 Starting database seeding process...');

        // 1. Seed the application roles first.
        $this->call(RoleSeeder::class);

        // 2. Import all legacy data from the SQL file.
        $this->call(ImportLegacyDataSeeder::class);

        // 3. Create the default admin user.
        $this->call(AdminUserSeeder::class);

        // 4. Sync users from 'dosen' and 'mahasiswa' tables.
        // (Pastikan akun User dosen terbentuk dulu di sini)
        $this->call(UserSyncSeeder::class);

        // ==========================================================
        // 5. [FIX] AUTO-ASSIGN ROLE DOSEN PEMBIMBING
        // ==========================================================
        // Karena import SQL tidak memicu event Eloquent, kita harus
        // melakukan scanning manual di sini untuk memberikan role.
        
        $this->command->info('🔄 Syncing "dosen_pembimbing" roles based on Mahasiswa data...');

        // Ambil semua email dosen yang terdaftar sebagai wali di tabel mahasiswa
        $dosenWaliEmails = Mahasiswa::whereNotNull('id_dosen_wali')
            ->where('id_dosen_wali', '!=', '')
            ->distinct()
            ->pluck('id_dosen_wali');

        $count = 0;
        foreach ($dosenWaliEmails as $email) {
            // Cari User dosen berdasarkan email
            $user = User::where('email', $email)->first();

            // Jika User ada & belum punya role, kita kasih
            if ($user) {
                // Pastikan role exist sebelum assign untuk menghindari error
                if (Role::where('name', 'dosen_pembimbing')->exists()) {
                    $user->assignRole('dosen_pembimbing');
                    $count++;
                }
            }
        }

        $this->command->info("✅ Success! Assigned 'dosen_pembimbing' role to {$count} lecturers.");
        $this->command->info('🎉 Database seeding completed successfully.');
    }
}