<?php

namespace App\Http\Controllers\DosenKonseling;

use App\Http\Controllers\Controller;
use App\Models\Konseling;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // TAMBAHAN PENTING
use PhpOffice\PhpWord\TemplateProcessor;
use Carbon\Carbon;

class PengajuanController extends Controller
{
    /**
     * Menampilkan daftar semua pengajuan konseling yang perlu ditangani.
     */
    public function index()
    {
        // Ambil semua pengajuan yang statusnya butuh tindakan:
        // 'Menunggu Verifikasi' (butuh diverifikasi)
        // 'Disetujui' (butuh dibuatkan jadwal)
        $daftarTugas = Konseling::whereIn('status_konseling', ['Menunggu Verifikasi', 'Disetujui'])
                                  ->with('mahasiswa.user') // Eager load relasi
                                  ->latest('tgl_pengajuan')
                                  ->get();

        return view('dosen-konseling.pengajuan.index', compact('daftarTugas'));
    }

    /**
     * Menampilkan detail satu pengajuan konseling.
     */
    public function show(Konseling $pengajuan)
    {
        // Eager load relasi yang dibutuhkan di view 'show'
        $pengajuan->load('mahasiswa.user', 'mahasiswa.prodi');
        return view('dosen-konseling.pengajuan.show', compact('pengajuan'));
    }

    /**
     * Memperbarui status pengajuan.
     */
    public function updateStatus(Request $request, Konseling $pengajuan)
    {
        // Validasi: Pastikan status valid dan alasan wajib diisi jika Ditolak/Revisi
        $request->validate([
            'status_konseling' => 'required|string|in:Disetujui,Ditolak,Perlu Revisi',
            'alasan_penolakan' => 'nullable|string|required_if:status_konseling,Ditolak,Perlu Revisi',
        ], [
            'alasan_penolakan.required_if' => 'Alasan penolakan atau catatan revisi wajib diisi jika status adalah Ditolak atau Perlu Revisi.',
        ]);

        // Update status utama
        $pengajuan->status_konseling = $request->status_konseling;
        
        // Simpan waktu persetujuan jika disetujui (opsional, tapi bagus untuk tracking)
        if ($request->status_konseling == 'Disetujui') {
            $pengajuan->persetujuan_diberikan_pada = now();
        }

        // Logika penyimpanan alasan_penolakan yang BENAR
        if ($request->status_konseling === 'Ditolak' || $request->status_konseling === 'Perlu Revisi') {
            // Simpan alasan jika statusnya Ditolak atau Perlu Revisi
             if (!empty($request->alasan_penolakan)) {
                 $pengajuan->alasan_penolakan = $request->alasan_penolakan;
             } else {
                 // Fallback jika input kosong (seharusnya dicegah validasi)
                 $pengajuan->alasan_penolakan = null;
             }
        } else {
            // Jika status Disetujui, pastikan alasan_penolakan dikosongkan (agar tidak bingung nanti)
            $pengajuan->alasan_penolakan = null;
        }

        // Simpan perubahan ke database
        $pengajuan->save();

        return redirect()->route('dosen-konseling.pengajuan.index')->with('success', 'Status pengajuan berhasil diperbarui.');
    }

    /**
     * Download Bukti Survei Mahasiswa (Versi Dosen)
     */
    public function downloadSurvei(Konseling $pengajuan)
    {
        // 1. Cek Hak Akses (Pastikan Dosen ini yang menangani konseling tersebut)
        
        /** @var \App\Models\User $user */
        $user = Auth::user(); // FIX: Gunakan variabel user yang jelas
        
        // Ambil ID Dosen (Handle kemungkinan relasi null biar aman)
        $dosenId = $user->dosen->id_dosen ?? $user->dosen->id ?? null;

        if (!$dosenId) {
            return redirect()->back()->with('error', 'Data profil dosen tidak ditemukan.');
        }
        
        // Cek via tabel JadwalKonseling (Relasi Many-to-Many atau One-to-Many)
        // Asumsi: Konseling punya jadwal yang terhubung ke dosen_konseling
        // (Opsional: Aktifkan jika ingin membatasi hanya dosen yang menangani)
        /*
        $isAuthorized = $pengajuan->jadwalKonseling()
                                  ->where('id_dosen_konseling', $dosenId)
                                  ->exists();
        */

        $survei = $pengajuan->surveiKepuasan;
        if (!$survei) {
            return redirect()->back()->with('error', 'Mahasiswa belum mengisi survei kepuasan.');
        }

        // 2. Lokasi Template (SESUAIKAN DENGAN TEMPLATE YANG BENAR)
        $templatePath = public_path('templates/template_survei.docx'); 
        
        if (!file_exists($templatePath)) {
            return redirect()->back()->with('error', 'File template tidak ditemukan di: ' . $templatePath);
        }

        try {
            // 3. Proses Template
            $templateProcessor = new TemplateProcessor($templatePath);
            $mahasiswa = $pengajuan->mahasiswa;

            // --- MAPPING DATA (SESUAI TEMPLATE BARU) ---
            $templateProcessor->setValue('nama', $mahasiswa->user->name ?? '-');
            $templateProcessor->setValue('nim', $mahasiswa->nim);
            $templateProcessor->setValue('prodi', $mahasiswa->prodi->nm_prodi ?? '-');
            $templateProcessor->setValue('email', $mahasiswa->email ?? '-');
            $templateProcessor->setValue('nohp', $mahasiswa->no_hp ?? '-');
            
            $tempat = $mahasiswa->tmpt_lahir ?? 'Banda Aceh'; 
            $tglLahir = $mahasiswa->tgl_lahir ? Carbon::parse($mahasiswa->tgl_lahir)->translatedFormat('d F Y') : '-';
            $templateProcessor->setValue('ttl', "$tempat, $tglLahir");
            $templateProcessor->setValue('alamat', $mahasiswa->jln ?? '-'); 
            
            // Tanggal Cetak (Hari ini)
            $templateProcessor->setValue('tgl_cetak', now()->translatedFormat('d F Y'));

            // --- JAWABAN (Handle Enter) ---
            $templateProcessor->setValue('jawaban_1', str_replace("\n", "<w:br/>", htmlspecialchars($survei->pemahaman_baru)));
            $templateProcessor->setValue('jawaban_2', str_replace("\n", "<w:br/>", htmlspecialchars($survei->perasaan)));
            $templateProcessor->setValue('jawaban_3', str_replace("\n", "<w:br/>", htmlspecialchars($survei->tindakan)));
            $templateProcessor->setValue('jawaban_4', str_replace("\n", "<w:br/>", htmlspecialchars($survei->tanggung_jawab)));
            // $templateProcessor->setValue('rating', $survei->rating_kepuasan); // Aktifkan jika ada ${rating}

            // 4. Download
            $cleanNim = preg_replace('/[^A-Za-z0-9\-]/', '', $mahasiswa->nim);
            $fileName = 'Bukti_Evaluasi_' . $cleanNim . '_' . $pengajuan->id_konseling . '.docx';
            $tempPath = storage_path('app/public/' . $fileName);
            
            // Pastikan folder ada
            if (!file_exists(dirname($tempPath))) {
                mkdir(dirname($tempPath), 0755, true);
            }

            $templateProcessor->saveAs($tempPath);

            return response()->download($tempPath)->deleteFileAfterSend(true);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memproses dokumen: ' . $e->getMessage());
        }
    }
}