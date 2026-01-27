<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Mahasiswa;
use App\Models\User;
use Spatie\Permission\Models\Role;

class SyncDosenPembimbing extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-dosen-pembimbing';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Otomatis memberikan role dosen_pembimbing kepada dosen yang memiliki mahasiswa asuh';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Memulai sinkronisasi Role Dosen Pembimbing...');

        // 1. Ambil semua email dosen wali unik dari tabel mahasiswa
        // Filter: yang kolom id_dosen_wali tidak kosong
        $listEmailDosen = Mahasiswa::whereNotNull('id_dosen_wali')
            ->where('id_dosen_wali', '!=', '')
            ->distinct()
            ->pluck('id_dosen_wali');

        $this->info('Ditemukan ' . $listEmailDosen->count() . ' dosen yang memiliki mahasiswa.');

        $bar = $this->output->createProgressBar($listEmailDosen->count());
        $bar->start();

        $updatedCount = 0;

        foreach ($listEmailDosen as $email) {
            // 2. Cari User-nya
            $user = User::where('email', $email)->first();

            if ($user) {
                // 3. Cek apakah role sudah ada, jika belum assign
                if (!$user->hasRole('dosen_pembimbing')) {
                    $user->assignRole('dosen_pembimbing');
                    $updatedCount++;
                }
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        
        $this->info("Selesai! {$updatedCount} dosen baru saja diberikan role 'dosen_pembimbing'.");
        $this->info("Sisanya sudah memiliki role tersebut sebelumnya.");
    }
}