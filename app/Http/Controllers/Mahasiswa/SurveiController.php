<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Konseling;
use App\Models\SurveiKepuasanMahasiswa;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpWord\TemplateProcessor;
use Carbon\Carbon;

class SurveiController extends Controller
{
    /**
     * Menampilkan Form Survei
     */
    public function create(Konseling $konseling)
    {
        $mahasiswa = Auth::user()->mahasiswa;

        // 1. Cek Kepemilikan (Security)
        if ($konseling->nim_mahasiswa !== $mahasiswa->nim) {
            abort(403, 'Akses Ditolak. Ini bukan data konseling Anda.');
        }

        // 2. Cek Status (Hanya yang selesai boleh disurvei)
        if ($konseling->status_konseling !== 'Selesai') {
            return redirect()->route('mahasiswa.riwayat.index')
                ->with('error', 'Survei hanya dapat diisi setelah konseling dinyatakan SELESAI.');
        }

        // 3. Cek Duplikasi (Jangan sampai isi 2x)
        if ($konseling->surveiKepuasan) {
            return redirect()->route('mahasiswa.riwayat.show', $konseling->id_konseling)
                ->with('info', 'Anda sudah mengisi survei untuk sesi ini.');
        }

        return view('mahasiswa.survei.create', compact('konseling', 'mahasiswa'));
    }

    /**
     * Simpan Survei
     */
    public function store(Request $request, Konseling $konseling)
    {
        $mahasiswa = Auth::user()->mahasiswa;

        // Validasi Akses & Status lagi (Double Check)
        if ($konseling->nim_mahasiswa !== $mahasiswa->nim || $konseling->status_konseling !== 'Selesai') {
            abort(403);
        }

        // Validasi Input
        $request->validate([
            'rating_kepuasan' => 'required|integer|min:1|max:5',
            'pemahaman_baru'  => 'required|string|min:10|max:500',
            'perasaan'        => 'required|string|min:10|max:500',
            'tindakan'        => 'required|string|min:10|max:500',
            'tanggung_jawab'  => 'required|string|min:10|max:500',
        ], [
            'max' => 'Jawaban maksimal 500 karakter agar muat di dokumen.',
            'min' => 'Jawaban terlalu singkat, mohon jelaskan lebih detail.',
        ]);

        // Simpan ke Database
        SurveiKepuasanMahasiswa::create([
            'id_konseling'    => $konseling->id_konseling,
            'nim_mahasiswa'   => $mahasiswa->nim, // Penting: Data ini wajib masuk
            'rating_kepuasan' => $request->rating_kepuasan,
            'pemahaman_baru'  => $request->pemahaman_baru,
            'perasaan'        => $request->perasaan,
            'tindakan'        => $request->tindakan,
            'tanggung_jawab'  => $request->tanggung_jawab,
        ]);

        return redirect()->route('mahasiswa.riwayat.show', $konseling->id_konseling)
            ->with('success', 'Terima kasih! Evaluasi Anda berhasil disimpan.');
    }

    /**
     * Download Word (.docx)
     */
    public function download(Konseling $konseling)
    {
        $mahasiswa = Auth::user()->mahasiswa;

        // Validasi Akses
        if ($konseling->nim_mahasiswa !== $mahasiswa->nim) {
            abort(403);
        }

        $survei = $konseling->surveiKepuasan;
        if (!$survei) {
            return redirect()->back()->with('error', 'Data survei belum ditemukan.');
        }

        // Lokasi Template
        $templatePath = public_path('templates/template_survei.docx');

        if (!file_exists($templatePath)) {
            // Fail gracefully (jangan dd di production)
            return redirect()->back()->with('error', 'File template tidak ditemukan. Hubungi admin.');
        }

        try {
            $templateProcessor = new TemplateProcessor($templatePath);

            // Mapping Data Mahasiswa
            $templateProcessor->setValue('nama', $mahasiswa->user->name ?? '-');
            $templateProcessor->setValue('nim', $mahasiswa->nim);
            $templateProcessor->setValue('prodi', $mahasiswa->prodi->nm_prodi ?? '-');
            $templateProcessor->setValue('email', $mahasiswa->email ?? '-');
            $templateProcessor->setValue('nohp', $mahasiswa->no_hp ?? '-');
            
            $tempat = $mahasiswa->tmpt_lahir ?? 'Banda Aceh';
            $tglLahir = $mahasiswa->tgl_lahir ? Carbon::parse($mahasiswa->tgl_lahir)->translatedFormat('d F Y') : '-';
            $templateProcessor->setValue('ttl', "$tempat, $tglLahir");
            $templateProcessor->setValue('alamat', $mahasiswa->jln ?? '-');

            // Jawaban & Rating
            // Menggunakan rating dari database, default '0' jika error
            $templateProcessor->setValue('rating', $survei->rating_kepuasan ?? '0');
            
            // Sanitasi input agar tidak merusak format XML Word
            $templateProcessor->setValue('jawaban_1', str_replace("\n", "<w:br/>", htmlspecialchars($survei->pemahaman_baru)));
            $templateProcessor->setValue('jawaban_2', str_replace("\n", "<w:br/>", htmlspecialchars($survei->perasaan)));
            $templateProcessor->setValue('jawaban_3', str_replace("\n", "<w:br/>", htmlspecialchars($survei->tindakan)));
            $templateProcessor->setValue('jawaban_4', str_replace("\n", "<w:br/>", htmlspecialchars($survei->tanggung_jawab)));

            // Download Logic
            $cleanNim = preg_replace('/[^A-Za-z0-9\-]/', '', $mahasiswa->nim);
            $fileName = 'Bukti_Evaluasi_' . $cleanNim . '_' . $konseling->id_konseling . '.docx';
            $tempPath = storage_path('app/public/' . $fileName);
            
            // Buat folder storage/app/public jika belum ada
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