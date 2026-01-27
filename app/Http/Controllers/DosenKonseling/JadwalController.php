<?php

namespace App\Http\Controllers\DosenKonseling;

use App\Http\Controllers\Controller;
use App\Models\JadwalKonseling;
use App\Models\Konseling;
use App\Models\HasilKonseling;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class JadwalController extends Controller
{
    public function index()
    {
        $dosen = Auth::user()->dosen;
        if (!$dosen) abort(403, 'Profil Dosen tidak ditemukan.');

        $dosenId = $dosen->id_dosen ?? $dosen->id;

        $jadwal = JadwalKonseling::where('id_dosen_konseling', $dosenId)
                                 ->whereDoesntHave('hasilKonseling')
                                 ->with('konseling.mahasiswa.user')
                                 ->orderBy('tgl_sesi', 'asc')
                                 ->orderBy('waktu_mulai', 'asc')
                                 ->get();

        return view('dosen-konseling.jadwal.index', compact('jadwal'));
    }

    public function create(Konseling $pengajuan)
    {
        if (!in_array($pengajuan->status_konseling, ['Disetujui', 'Butuh Sesi Lanjutan'])) {
            return redirect()->route('dosen-konseling.pengajuan.index')
                             ->with('error', 'Jadwal hanya bisa dibuat untuk kasus yang disetujui.');
        }
        return view('dosen-konseling.jadwal.create', compact('pengajuan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_konseling' => 'required|exists:konseling,id_konseling',
            'tanggal_konseling' => 'required|date|after_or_equal:today',
            'waktu_mulai' => [
                'required',
                function ($attribute, $value, $fail) use ($request) {
                    $now = Carbon::now('Asia/Jakarta');
                    if ($request->tanggal_konseling == $now->toDateString()) {
                        if ($value < $now->format('H:i')) {
                            $fail('Waktu mulai tidak boleh sebelum jam sekarang.');
                        }
                    }
                },
            ],
            'waktu_selesai' => 'required|after:waktu_mulai',
            'metode_konseling' => 'required|string|in:Online,Offline',
            'lokasi' => 'required|string|max:255', 
        ], [
            'tanggal_konseling.after_or_equal' => 'Tanggal minimal adalah hari ini.',
        ]);

        try {
            $dosen = Auth::user()->dosen;
            $dosenId = $dosen->id_dosen ?? $dosen->id;

            JadwalKonseling::create([
                'id_konseling' => $request->id_konseling,
                'id_dosen_konseling' => $dosenId,
                'tgl_sesi' => $request->tanggal_konseling,
                'waktu_mulai' => Carbon::parse($request->waktu_mulai)->format('H:i:s'),
                'waktu_selesai' => Carbon::parse($request->waktu_selesai)->format('H:i:s'),
                'metode_konseling' => $request->metode_konseling,
                'lokasi' => $request->lokasi,
            ]);

            $konseling = Konseling::find($request->id_konseling);
            $konseling->update(['status_konseling' => 'Terjadwal']);

            return redirect()->route('dosen-konseling.jadwal.index')->with('success', 'Jadwal berhasil dibuat.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(JadwalKonseling $jadwal)
    {
         $dosen = Auth::user()->dosen;
         $dosenId = $dosen->id_dosen ?? $dosen->id;
         if ($jadwal->id_dosen_konseling != $dosenId) abort(403);
 
         return view('dosen-konseling.jadwal.edit', compact('jadwal'));
    }

    public function update(Request $request, JadwalKonseling $jadwal)
    {
        $request->validate([
            'tanggal_konseling' => 'required|date|after_or_equal:today',
            'waktu_mulai' => [
                'required',
                function ($attribute, $value, $fail) use ($request) {
                    $now = Carbon::now('Asia/Jakarta');
                    if ($request->tanggal_konseling == $now->toDateString()) {
                        if ($value < $now->format('H:i')) {
                            $fail('Waktu mulai tidak boleh sebelum jam sekarang.');
                        }
                    }
                },
            ],
            'waktu_selesai' => 'required|after:waktu_mulai',
            'metode_konseling' => 'required|string|in:Online,Offline',
            'lokasi' => 'required|string|max:255',
        ], [
            'tanggal_konseling.after_or_equal' => 'Tanggal minimal adalah hari ini.',
        ]);

        try {
            $jadwal->update([
                'tgl_sesi' => $request->tanggal_konseling,
                'waktu_mulai' => Carbon::parse($request->waktu_mulai)->format('H:i:s'),
                'waktu_selesai' => Carbon::parse($request->waktu_selesai)->format('H:i:s'),
                'metode_konseling' => $request->metode_konseling,
                'lokasi' => $request->lokasi,
            ]);
            return redirect()->route('dosen-konseling.jadwal.index')->with('success', 'Jadwal diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal: ' . $e->getMessage())->withInput();
        }
    }

    public function mulaiSesi(JadwalKonseling $jadwal)
    {
        $jadwal->load('konseling.mahasiswa.user');
        return view('dosen-konseling.jadwal.mulai-sesi', compact('jadwal'));
    }

    public function simpanSesi(Request $request, JadwalKonseling $jadwal)
    {
        $request->validate([
            'hasil_konseling' => 'required|string|min:5',
            'rekomendasi' => 'nullable|string',
            'status_akhir' => 'required|in:Selesai,Butuh Sesi Lanjutan',
        ]);

        try {
            HasilKonseling::updateOrCreate(
                ['id_jadwal' => $jadwal->id_jadwal],
                ['diagnosis' => $request->hasil_konseling, 'rekomendasi' => $request->rekomendasi]
            );
            $jadwal->konseling->update(['status_konseling' => $request->status_akhir]);
            return redirect()->route('dosen-konseling.kasus.index')->with('success', 'Sesi disimpan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal: ' . $e->getMessage())->withInput();
        }
    }
}