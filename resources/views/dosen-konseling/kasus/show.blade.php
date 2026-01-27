<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Kasus Konseling') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            {{-- TOMBOL KEMBALI --}}
            <a href="{{ route('dosen-konseling.kasus.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-900 font-medium transition">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali ke Daftar Kasus
            </a>

            {{-- 1. HEADER & STATUS --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h3 class="text-2xl font-bold text-gray-800">
                        {{ $konseling->mahasiswa->nm_mhs ?? $konseling->mahasiswa->user->name ?? 'Mahasiswa' }}
                    </h3>
                    <div class="flex flex-wrap gap-3 mt-2 text-sm text-gray-600">
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                            {{ $konseling->nim_mahasiswa }}
                        </span>
                        <span>•</span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            {{ $konseling->mahasiswa->prodi->nm_prodi ?? '-' }}
                        </span>
                        <span>•</span>
                         <span class="flex items-center gap-1">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            {{ $konseling->mahasiswa->no_hp ?? '-' }}
                        </span>
                    </div>
                </div>
                <div>
                    <span class="px-4 py-2 rounded-full text-sm font-bold tracking-wide shadow-sm
                        {{ $konseling->status_konseling == 'Selesai' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-blue-100 text-blue-800 border border-blue-200' }}">
                        {{ $konseling->status_konseling }}
                    </span>
                </div>
            </div>

            {{-- 2. DETAIL LENGKAP PENGAJUAN (DATA YANG SEBELUMNYA HILANG) --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-100">
                    <h3 class="font-bold text-gray-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Detail Informasi Pengajuan
                    </h3>
                </div>
                <div class="p-6 grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    {{-- Kolom Kiri: Metadata --}}
                    <div class="lg:col-span-1 space-y-6">
                        <div>
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-2">Tipe Konseli</span>
                            <span class="px-3 py-1 bg-indigo-50 text-indigo-700 border border-indigo-100 rounded text-sm font-medium">
                                {{ $konseling->tipe_konseli ?? 'Individu' }}
                            </span>
                        </div>

                        <div>
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-2">Kategori Masalah</span>
                            <div class="flex flex-wrap gap-2">
                                @if(is_array($konseling->jenis_permasalahan) && count($konseling->jenis_permasalahan) > 0)
                                    @foreach($konseling->jenis_permasalahan as $jenis)
                                        <span class="px-2 py-1 bg-gray-100 text-gray-600 border border-gray-200 rounded text-xs font-medium">
                                            {{ $jenis }}
                                        </span>
                                    @endforeach
                                @elseif(json_decode($konseling->jenis_permasalahan))
                                     @foreach(json_decode($konseling->jenis_permasalahan) as $jenis)
                                        <span class="px-2 py-1 bg-gray-100 text-gray-600 border border-gray-200 rounded text-xs font-medium">
                                            {{ $jenis }}
                                        </span>
                                    @endforeach
                                @else
                                    <span class="text-gray-400 text-sm italic">- Tidak ada kategori -</span>
                                @endif
                            </div>
                        </div>

                         <div>
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-1">Tanggal Pengajuan</span>
                            <p class="text-sm font-medium text-gray-700">
                                {{ \Carbon\Carbon::parse($konseling->tgl_pengajuan)->translatedFormat('l, d F Y') }}
                            </p>
                        </div>
                    </div>

                    {{-- Kolom Kanan: Deskripsi Panjang --}}
                    <div class="lg:col-span-2 space-y-6 border-l border-gray-100 lg:pl-8">
                        <div>
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-2">Deskripsi Permasalahan</span>
                            <div class="p-4 bg-gray-50 rounded-lg border border-gray-100 text-sm text-gray-800 leading-relaxed whitespace-pre-line">
                                {{ $konseling->deskripsi_masalah ?? $konseling->permasalahan ?? 'Tidak ada deskripsi.' }}
                            </div>
                        </div>

                        <div>
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-2">Tujuan / Harapan Konseling</span>
                            <p class="text-sm text-gray-700 p-3 border border-gray-100 rounded-lg">
                                {{ $konseling->tujuan_konseling ?? $konseling->harapan_konseling ?? '-' }}
                            </p>
                        </div>

                        {{-- Tampilkan Asesmen K10 Jika Ada --}}
                        @if(!empty($konseling->asesmen_k10) && (is_array($konseling->asesmen_k10) || json_decode($konseling->asesmen_k10)))
                            <div class="mt-4 pt-4 border-t border-gray-100">
                                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-2">Data Asesmen Awal (K10)</span>
                                <div class="bg-orange-50 p-4 rounded-lg border border-orange-100">
                                    <p class="text-xs text-orange-800 font-medium mb-2">Mahasiswa telah mengisi kuesioner asesmen awal.</p>
                                    <button type="button" onclick="document.getElementById('detail-k10').classList.toggle('hidden')" class="text-xs text-indigo-600 hover:underline font-bold">
                                        Lihat/Sembunyikan Detail Jawaban
                                    </button>
                                    <div id="detail-k10" class="hidden mt-3 space-y-2">
                                        @php 
                                            $asesmen = is_array($konseling->asesmen_k10) ? $konseling->asesmen_k10 : json_decode($konseling->asesmen_k10, true);
                                        @endphp
                                        @if($asesmen)
                                            @foreach($asesmen as $key => $value)
                                                <div class="flex justify-between text-xs border-b border-orange-200 pb-1">
                                                    <span class="text-gray-600">Pertanyaan {{ $loop->iteration }}</span>
                                                    <span class="font-bold text-gray-800">{{ $value }}</span>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- 3. RIWAYAT SESI --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Riwayat Sesi Konseling
                    </h3>

                    @if($konseling->jadwalSesi->isEmpty())
                        <div class="text-center py-8 bg-gray-50 rounded-lg border border-dashed border-gray-300">
                            <p class="text-gray-500 text-sm">Belum ada sesi yang dijadwalkan.</p>
                        </div>
                    @else
                        <div class="space-y-6">
                            @foreach($konseling->jadwalSesi as $index => $jadwal)
                                <div class="border rounded-lg overflow-hidden transition hover:shadow-md {{ $jadwal->hasilKonseling ? 'border-green-200 bg-green-50/30' : 'border-gray-200' }}">
                                    {{-- HEADER JADWAL --}}
                                    <div class="bg-white p-4 border-b flex justify-between items-center">
                                        <div>
                                            <span class="font-bold text-gray-800">Sesi Ke-{{ $index + 1 }}</span>
                                            <span class="text-sm text-gray-500 ml-2">
                                                {{ \Carbon\Carbon::parse($jadwal->tgl_sesi)->translatedFormat('l, d F Y') }}
                                                <span class="mx-1 text-gray-300">|</span>
                                                {{ \Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H:i') }} WIB
                                            </span>
                                        </div>
                                        <div>
                                            @if($jadwal->hasilKonseling)
                                                <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-bold rounded uppercase tracking-wider">Selesai</span>
                                            @else
                                                <span class="px-2 py-1 bg-yellow-100 text-yellow-700 text-xs font-bold rounded uppercase tracking-wider">Terjadwal</span>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- ISI HASIL / CATATAN --}}
                                    <div class="p-5">
                                        @if($jadwal->hasilKonseling)
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                                <div>
                                                    <h4 class="text-xs font-bold text-gray-500 uppercase mb-2">Diagnosis / Observasi</h4>
                                                    <div class="p-3 bg-white rounded border border-green-100 text-gray-800 text-sm leading-relaxed shadow-sm">
                                                        {{ $jadwal->hasilKonseling->diagnosis ?? 'Tidak ada catatan.' }}
                                                    </div>
                                                </div>

                                                <div>
                                                    <h4 class="text-xs font-bold text-gray-500 uppercase mb-2">Rekomendasi / Tindak Lanjut</h4>
                                                    <div class="p-3 bg-white rounded border border-green-100 text-gray-800 text-sm leading-relaxed shadow-sm">
                                                        {{ $jadwal->hasilKonseling->rekomendasi ?? '-' }}
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-3 text-xs text-gray-400 text-right">
                                                Input: {{ \Carbon\Carbon::parse($jadwal->hasilKonseling->created_at)->diffForHumans() }}
                                            </div>
                                        @else
                                            <div class="flex justify-between items-center bg-white p-4 rounded border border-gray-100">
                                                <p class="text-gray-500 text-sm italic">Hasil sesi belum diinput.</p>
                                                <a href="{{ route('dosen-konseling.jadwal.mulaiSesi', $jadwal->id_jadwal) }}" 
                                                   class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
                                                    Mulai Sesi
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- 4. HASIL SURVEI (TETAP SAYA PERTAHANKAN KARENA SUDAH FIX) --}}
            @if($konseling->status_konseling == 'Selesai' || $konseling->surveiKepuasan)
                <div class="bg-white p-6 rounded-xl shadow-sm border border-emerald-100 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-50 rounded-bl-full opacity-50 -mr-10 -mt-10"></div>
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 border-b border-gray-100 pb-4 relative z-10">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                            <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Hasil Evaluasi Mahasiswa
                        </h3>
                        <div class="mt-4 md:mt-0">
                            @if($konseling->surveiKepuasan)
                                <a href="{{ route('dosen-konseling.kasus.downloadSurvei', $konseling->id_konseling) }}" 
                                   class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white text-xs font-bold uppercase tracking-widest rounded-lg hover:bg-emerald-700 transition shadow-md shadow-emerald-200 gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                    Download Bukti (.docx)
                                </a>
                            @else
                                <span class="px-4 py-2 bg-gray-100 text-gray-500 text-xs font-bold rounded-lg border border-gray-200">Mahasiswa belum mengisi survei</span>
                            @endif
                        </div>
                    </div>
                    @if($konseling->surveiKepuasan)
                        <div class="grid grid-cols-1 gap-6 relative z-10">
                            <div class="bg-gradient-to-r from-yellow-50 to-orange-50 p-4 rounded-xl border border-yellow-200 flex items-center gap-4 shadow-sm">
                                <div class="bg-white p-2 rounded-full shadow-sm">
                                    <span class="text-2xl font-black text-yellow-500">{{ $konseling->surveiKepuasan->rating_kepuasan }}</span>
                                    <span class="text-xs text-gray-400 font-bold">/5</span>
                                </div>
                                <div class="flex-1">
                                    <span class="block text-xs font-bold text-yellow-800 uppercase tracking-wide mb-1">Tingkat Kepuasan</span>
                                    <div class="flex text-yellow-400">
                                        @php $rating = $konseling->surveiKepuasan->rating_kepuasan; @endphp
                                        @for($i=1; $i<=5; $i++)
                                            <svg class="w-6 h-6 {{ $i <= $rating ? 'fill-current text-yellow-400' : 'text-gray-300 fill-current opacity-50' }}" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                            <div class="space-y-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="p-4 bg-gray-50 rounded-lg border border-gray-100 hover:border-emerald-200 transition group">
                                        <strong class="block text-emerald-600 text-xs uppercase mb-2 font-bold group-hover:text-emerald-700">Pemahaman Baru</strong>
                                        <p class="text-gray-800 text-sm leading-relaxed">{{ $konseling->surveiKepuasan->pemahaman_baru }}</p>
                                    </div>
                                    <div class="p-4 bg-gray-50 rounded-lg border border-gray-100 hover:border-emerald-200 transition group">
                                        <strong class="block text-emerald-600 text-xs uppercase mb-2 font-bold group-hover:text-emerald-700">Perasaan Saat Ini</strong>
                                        <p class="text-gray-800 text-sm leading-relaxed">{{ $konseling->surveiKepuasan->perasaan }}</p>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="p-4 bg-gray-50 rounded-lg border border-gray-100 hover:border-emerald-200 transition group">
                                        <strong class="block text-emerald-600 text-xs uppercase mb-2 font-bold group-hover:text-emerald-700">Rencana Tindakan</strong>
                                        <p class="text-gray-800 text-sm leading-relaxed">{{ $konseling->surveiKepuasan->tindakan }}</p>
                                    </div>
                                    <div class="p-4 bg-gray-50 rounded-lg border border-gray-100 hover:border-emerald-200 transition group">
                                        <strong class="block text-emerald-600 text-xs uppercase mb-2 font-bold group-hover:text-emerald-700">Tanggung Jawab</strong>
                                        <p class="text-gray-800 text-sm leading-relaxed">{{ $konseling->surveiKepuasan->tanggung_jawab }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-12">
                            <p class="text-sm text-gray-500">Mahasiswa belum mengisi formulir survei.</p>
                        </div>
                    @endif
                </div>
            @endif

        </div>
    </div>
</x-app-layout>