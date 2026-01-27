<?php

namespace App\Http\Controllers\DosenKonseling;

use App\Http\Controllers\Controller;
use App\Models\Konseling;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use PhpOffice\PhpWord\TemplateProcessor; // Wajib import library ini
use Carbon\Carbon;

class KasusController extends Controller
{
    /**
     * Menampilkan daftar kasus (Riwayat Konseling yang sudah selesai/berjalan).
     * Filter berdasarkan status yang relevan untuk dosen.
     */
    public function index(Request $request)
    {
        // Gabungkan semua status yang relevan agar data tidak hilang
        $query = Konseling::whereIn('status_konseling', [
            'Terjadwal', 
            'Butuh Sesi Lanjutan', 
            'Disetujui', 
            'Selesai'
        ])
        ->with(['mahasiswa.user', 'mahasiswa.prodi']);

        // Fitur Pencarian Nama Mahasiswa
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('mahasiswa.user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        // Urutkan dari yang terbaru
        $riwayatKasus = $query->latest('tgl_pengajuan')->paginate(10);

        return view('dosen-konseling.kasus.index', compact('riwayatKasus'));
    }

    /**
     * Menampilkan detail kasus spesifik.
     * Menggunakan Eager Loading agar semua data (termasuk survei) terpanggil.
     */
    public function show(Konseling $konseling)
    {
        // FIX: Tambahkan 'surveiKepuasan' di sini agar rating tidak NULL/0 saat dipanggil view
        $konseling->load([
            'mahasiswa.user', 
            'mahasiswa.prodi', 
            'dosenWali.user',
            'jadwalSesi.hasilKonseling', // Memuat semua sesi dan hasilnya
            'surveiKepuasan'             // PENTING: Load relasi survei
        ]);

        return view('dosen-konseling.kasus.show', compact('konseling'));
    }

    /**
     * Fitur Download Bukti Survei (PDF/Word).
     * Menggunakan TemplateProcessor untuk mengisi data ke template .docx
     */
    public function downloadSurvei(Konseling $konseling)
    {
        // 1. Validasi: Cek apakah mahasiswa sudah isi survei
        $survei = $konseling->surveiKepuasan;
        if (!$survei) {
            return redirect()->back()->with('error', 'Mahasiswa belum mengisi survei kepuasan.');
        }

        // 2. Lokasi Template (Pastikan file ini ada di public/templates/)
        $templatePath = public_path('templates/template_survei.docx'); 
        
        if (!file_exists($templatePath)) {
            return redirect()->back()->with('error', 'File template (template_survei.docx) tidak ditemukan sistem.');
        }

        try {
            // 3. Proses Pengisian Data ke Template
            $templateProcessor = new TemplateProcessor($templatePath);
            $mahasiswa = $konseling->mahasiswa;

            // --- MAPPING DATA UTAMA ---
            $templateProcessor->setValue('nama', $mahasiswa->user->name ?? '-');
            $templateProcessor->setValue('nim', $mahasiswa->nim);
            $templateProcessor->setValue('prodi', $mahasiswa->prodi->nm_prodi ?? '-');
            $templateProcessor->setValue('email', $mahasiswa->email ?? '-');
            $templateProcessor->setValue('nohp', $mahasiswa->no_hp ?? '-');
            
            // Format Tanggal Lahir
            $tempat = $mahasiswa->tmpt_lahir ?? 'Banda Aceh'; 
            $tglLahir = $mahasiswa->tgl_lahir ? Carbon::parse($mahasiswa->tgl_lahir)->translatedFormat('d F Y') : '-';
            $templateProcessor->setValue('ttl', "$tempat, $tglLahir");
            $templateProcessor->setValue('alamat', $mahasiswa->jln ?? '-'); 
            $templateProcessor->setValue('tgl_cetak', now()->translatedFormat('d F Y'));

            // --- MAPPING JAWABAN SURVEI ---
            // Kita gunakan htmlspecialchars untuk mencegah karakter aneh merusak file word
            // Dan str_replace untuk menangani baris baru (enter)
            $templateProcessor->setValue('jawaban_1', str_replace("\n", "<w:br/>", htmlspecialchars($survei->pemahaman_baru ?? '-')));
            $templateProcessor->setValue('jawaban_2', str_replace("\n", "<w:br/>", htmlspecialchars($survei->perasaan ?? '-')));
            $templateProcessor->setValue('jawaban_3', str_replace("\n", "<w:br/>", htmlspecialchars($survei->tindakan ?? '-')));
            $templateProcessor->setValue('jawaban_4', str_replace("\n", "<w:br/>", htmlspecialchars($survei->tanggung_jawab ?? '-')));
            
            // Masukkan Rating (Bintang) ke Dokumen
            $templateProcessor->setValue('rating', $survei->rating_kepuasan ?? '0');

            // 4. Proses Download
            // Bersihkan NIM dari karakter aneh untuk nama file
            $cleanNim = preg_replace('/[^A-Za-z0-9\-]/', '', $mahasiswa->nim);
            $fileName = 'Bukti_Evaluasi_' . $cleanNim . '_' . $konseling->id_konseling . '.docx';
            $tempPath = storage_path('app/public/' . $fileName);
            
            // Buat folder jika belum ada
            if (!file_exists(dirname($tempPath))) {
                mkdir(dirname($tempPath), 0755, true);
            }

            // Simpan file sementara
            $templateProcessor->saveAs($tempPath);

            // Download dan hapus file sementara setelah selesai
            return response()->download($tempPath)->deleteFileAfterSend(true);

        } catch (\Exception $e) {
            // Log error jika terjadi masalah
            return redirect()->back()->with('error', 'Gagal memproses dokumen: ' . $e->getMessage());
        }
    }
}