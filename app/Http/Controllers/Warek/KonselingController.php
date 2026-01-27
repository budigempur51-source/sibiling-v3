<?php

namespace App\Http\Controllers\Warek;

use App\Http\Controllers\Controller;
use App\Models\KonselingDosen;
use Illuminate\Http\Request;
use Carbon\Carbon; // Pastikan Carbon diimport untuk validasi waktu

class KonselingController extends Controller
{
    /**
     * DASHBOARD UTAMA: Statistik & Overview.
     */
    public function dashboard()
    {
        // 1. Hitung Statistik
        $totalMasuk = KonselingDosen::count();
        
        $perluTindakan = KonselingDosen::where('status_konseling', 'Menunggu Verifikasi')->count();
        
        $jadwalAktif = KonselingDosen::where('status_konseling', 'Dijadwalkan')
            ->where('jadwal_konseling', '>=', now())
            ->count();

        $selesaiBulanIni = KonselingDosen::whereIn('status_konseling', ['Selesai', 'Ditolak'])
            ->whereMonth('updated_at', now()->month)
            ->count();

        // 2. Ambil 5 Aktivitas Terbaru
        $terbaru = KonselingDosen::with('user')
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get();

        return view('warek.dashboard', compact('totalMasuk', 'perluTindakan', 'jadwalAktif', 'selesaiBulanIni', 'terbaru'));
    }

    /**
     * INBOX: Hanya menampilkan status AKTIF (Menunggu & Dijadwalkan).
     */
    public function index()
    {
        $konseling = KonselingDosen::with('user')
            ->whereIn('status_konseling', ['Menunggu Verifikasi', 'Dijadwalkan'])
            ->orderByRaw("FIELD(status_konseling, 'Menunggu Verifikasi', 'Dijadwalkan')")
            ->orderBy('created_at', 'asc')
            ->paginate(10);

        return view('warek.konseling.index', compact('konseling'));
    }

    /**
     * RIWAYAT: Hanya menampilkan status SELESAI & DITOLAK.
     */
    public function riwayat()
    {
        $konseling = KonselingDosen::with('user')
            ->whereIn('status_konseling', ['Selesai', 'Ditolak'])
            ->orderBy('updated_at', 'desc')
            ->paginate(10);

        return view('warek.konseling.riwayat', compact('konseling'));
    }

    public function show(KonselingDosen $konseling)
    {
        $konseling->load('user');
        return view('warek.konseling.show', compact('konseling'));
    }

    public function update(Request $request, KonselingDosen $konseling)
    {
        $request->validate([
            'status_konseling' => 'required|string',
            'catatan_warek' => 'required|string|min:5',
            'jadwal_konseling' => [
                'nullable',
                'required_if:status_konseling,Dijadwalkan',
                'date',
                'after_or_equal:today', // Memastikan minimal hari ini
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->status_konseling === 'Dijadwalkan' && $value) {
                        $inputTime = Carbon::parse($value);
                        // Jika tanggal yang dipilih adalah hari ini, cek apakah jamnya sudah lewat
                        if ($inputTime->isToday()) {
                            if ($inputTime->lt(now())) {
                                $fail('Jika memilih hari ini, waktu atau jam konseling tidak boleh sudah terlewat.');
                            }
                        }
                    }
                },
            ],
            // Lokasi menjadi wajib jika status Dijadwalkan
            'lokasi_konseling' => 'nullable|required_if:status_konseling,Dijadwalkan|string|max:255',
        ], [
            // Pesan error kustom
            'jadwal_konseling.after_or_equal' => 'Tanggal verifikasi minimal adalah hari ini.',
            'lokasi_konseling.required_if' => 'Lokasi konseling wajib diisi jika status Dijadwalkan.',
        ]);

        $konseling->update([
            'status_konseling' => $request->status_konseling,
            'catatan_warek' => $request->catatan_warek,
            'jadwal_konseling' => $request->jadwal_konseling,
            'lokasi_konseling' => $request->lokasi_konseling,
        ]);

        if (in_array($request->status_konseling, ['Selesai', 'Ditolak'])) {
            return redirect()->route('warek.konseling.riwayat')
                ->with('success', 'Kasus telah diselesaikan dan dipindahkan ke Riwayat.');
        }

        return redirect()->route('warek.konseling.index')
            ->with('success', 'Status pengajuan berhasil diperbarui.');
    }
}