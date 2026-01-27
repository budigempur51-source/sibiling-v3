<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Detail Pengajuan Konseling') }} <span class="text-gray-400 text-lg font-normal">#{{ $pengajuan->id_konseling }}</span>
            </h2>
            <nav class="flex mt-2 md:mt-0" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('dosen-konseling.pengajuan.index') }}" class="text-sm font-medium text-gray-500 hover:text-indigo-600 transition">
                            Daftar Pengajuan
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                            </svg>
                            <span class="ml-1 text-sm font-medium text-gray-800 md:ml-2">Detail</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                {{-- KOLOM KIRI (UTAMA) --}}
                <div class="lg:col-span-2 space-y-6">

                    {{-- CARD 1: STATUS & AKSI VERIFIKASI --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-6">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900">Status Pengajuan</h3>
                                    <p class="text-sm text-gray-500">Tentukan tindakan untuk pengajuan ini.</p>
                                </div>
                                @php
                                    $status = $pengajuan->status_konseling;
                                    $badgeColor = match($status) {
                                        'Menunggu Verifikasi' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                        'Disetujui' => 'bg-blue-100 text-blue-800 border-blue-200',
                                        'Ditolak' => 'bg-red-100 text-red-800 border-red-200',
                                        'Perlu Revisi' => 'bg-orange-100 text-orange-800 border-orange-200',
                                        'Selesai' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                        default => 'bg-gray-100 text-gray-800 border-gray-200'
                                    };
                                @endphp
                                <span class="px-4 py-1.5 rounded-full text-sm font-bold border {{ $badgeColor }}">
                                    {{ $status }}
                                </span>
                            </div>

                            {{-- FORM VERIFIKASI (Hanya jika Menunggu) --}}
                            @if ($status == 'Menunggu Verifikasi')
                                <div class="bg-gray-50 p-5 rounded-xl border border-gray-200">
                                    <form action="{{ route('dosen-konseling.pengajuan.updateStatus', $pengajuan->id_konseling) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        
                                        <div class="mb-4">
                                            <label for="status_konseling" class="block text-sm font-bold text-gray-700 mb-2">Pilih Tindakan:</label>
                                            <select name="status_konseling" id="status_konseling" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                                <option value="Disetujui">✅ Setujui (Lanjut ke Penjadwalan)</option>
                                                <option value="Perlu Revisi">📝 Perlu Revisi (Kembalikan ke Mahasiswa)</option>
                                                <option value="Ditolak">⛔ Tolak Pengajuan</option>
                                            </select>
                                        </div>

                                        <div class="mb-4 hidden" id="alasan-penolakan-div">
                                            <label for="alasan_penolakan" class="block text-sm font-bold text-gray-700 mb-2">Catatan / Alasan:</label>
                                            <textarea name="alasan_penolakan" id="alasan_penolakan" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm placeholder-gray-400" placeholder="Jelaskan alasan penolakan atau bagian yang perlu direvisi..."></textarea>
                                        </div>

                                        <div class="flex justify-end pt-2">
                                            <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-lg shadow-md transition transform hover:-translate-y-0.5">
                                                Simpan Keputusan
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            @elseif($status == 'Disetujui')
                                <div class="flex justify-end">
                                    <a href="{{ route('dosen-konseling.jadwal.create', $pengajuan->id_konseling) }}" class="inline-flex items-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg shadow-md transition">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        Buat Jadwal Sesi
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- CARD 2: DETAIL PERMASALAHAN --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                Detail Permasalahan
                            </h3>
                            
                            <div class="space-y-5">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-1">Status Konseli</span>
                                        <span class="inline-flex items-center px-3 py-1 rounded-md text-sm font-medium bg-gray-100 text-gray-700">
                                            {{ $pengajuan->tipe_konseli ?? '-' }}
                                        </span>
                                    </div>
                                    <div>
                                        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-1">Kategori Masalah</span>
                                        @if(!empty($pengajuan->jenis_permasalahan) && is_array($pengajuan->jenis_permasalahan))
                                            <div class="flex flex-wrap gap-2">
                                                @foreach($pengajuan->jenis_permasalahan as $jenis)
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                                        {{ $jenis }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-gray-500 italic">-</span>
                                        @endif
                                    </div>
                                </div>

                                <div>
                                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-1">Deskripsi Keluhan</span>
                                    <div class="p-4 bg-gray-50 rounded-xl border border-gray-100 text-gray-800 text-sm leading-relaxed whitespace-pre-wrap">
                                        {{ $pengajuan->deskripsi_masalah ?? '-' }}
                                    </div>
                                </div>

                                <div>
                                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-1">Harapan Konseling</span>
                                    <div class="p-4 bg-gray-50 rounded-xl border border-gray-100 text-gray-800 text-sm leading-relaxed whitespace-pre-wrap">
                                        {{ $pengajuan->tujuan_konseling ?? '-' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- CARD 3: HASIL ASESMEN K10 --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                Screening Psikologis (K10)
                            </h3>
                            
                            @php
                                $k10_answers = $pengajuan->asesmen_k10 ?? [];
                                $k10_questions = [
                                    1 => 'Merasa lelah tanpa sebab yang jelas?',
                                    2 => 'Merasa cemas atau khawatir?',
                                    3 => 'Merasa sangat gugup / tak bisa tenang?',
                                    4 => 'Merasa putus asa?',
                                    5 => 'Merasa gelisah?',
                                    6 => 'Merasa sangat gelisah hingga tak bisa duduk diam?',
                                    7 => 'Merasa tertekan?',
                                    8 => 'Merasa berat melakukan segala hal?',
                                    9 => 'Merasa sangat sedih?',
                                    10 => 'Merasa tidak berharga?'
                                ];
                            @endphp

                            @if (!empty($k10_answers) && count($k10_answers) == 10)
                                <div class="bg-gray-50 rounded-xl border border-gray-100 overflow-hidden">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <tbody class="bg-white divide-y divide-gray-100">
                                            @foreach ($k10_questions as $index => $question)
                                                <tr>
                                                    <td class="px-4 py-3 text-xs font-medium text-gray-500 w-10 text-center">{{ $index }}</td>
                                                    <td class="px-4 py-3 text-sm text-gray-800">{{ $question }}</td>
                                                    <td class="px-4 py-3 text-sm font-bold text-indigo-700 text-right whitespace-nowrap">
                                                        {{ $k10_answers[$index - 1] ?? '-' }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-sm text-gray-500 italic">Data asesmen tidak tersedia.</p>
                            @endif
                        </div>
                    </div>

                    {{-- CARD 4: REKOMENDASI DOSEN WALI (KONDISIONAL) --}}
                    @if ($pengajuan->sumber_pengajuan == 'dosen_pa')
                        <div class="bg-purple-50 rounded-2xl shadow-sm border border-purple-200 overflow-hidden">
                            <div class="p-6">
                                <h3 class="text-lg font-bold text-purple-900 mb-4 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    Rekomendasi Dosen Wali
                                </h3>
                                
                                <div class="space-y-4">
                                    <div>
                                        <span class="text-xs font-bold text-purple-400 uppercase block mb-1">Aspek Permasalahan</span>
                                        @if(is_array($pengajuan->aspek_permasalahan))
                                            <div class="flex flex-wrap gap-2">
                                                @foreach($pengajuan->aspek_permasalahan as $aspek)
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800 border border-purple-200">
                                                        {{ $aspek }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-purple-500 italic">-</span>
                                        @endif
                                    </div>
                                    <div class="bg-white p-4 rounded-xl border border-purple-100">
                                        <span class="text-xs font-bold text-purple-400 uppercase block mb-1">Permasalahan Segera</span>
                                        <p class="text-purple-900 text-sm">{{ $pengajuan->permasalahan_segera ?? '-' }}</p>
                                    </div>
                                    <div class="bg-white p-4 rounded-xl border border-purple-100">
                                        <span class="text-xs font-bold text-purple-400 uppercase block mb-1">Upaya Sebelumnya</span>
                                        <p class="text-purple-900 text-sm">{{ $pengajuan->upaya_dilakukan ?? '-' }}</p>
                                    </div>
                                    <div class="bg-white p-4 rounded-xl border border-purple-100">
                                        <span class="text-xs font-bold text-purple-400 uppercase block mb-1">Harapan Dosen PA</span>
                                        <p class="text-purple-900 text-sm">{{ $pengajuan->harapan_pa ?? '-' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- CARD 5: HASIL SURVEI (JIKA SELESAI) --}}
                    @if($pengajuan->status_konseling == 'Selesai')
                        <div class="bg-emerald-50 rounded-2xl shadow-sm border border-emerald-200 overflow-hidden">
                            <div class="p-6">
                                <div class="flex justify-between items-center mb-6">
                                    <h3 class="text-lg font-bold text-emerald-900 flex items-center gap-2">
                                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        Hasil Evaluasi Mahasiswa
                                    </h3>
                                    @if($pengajuan->surveiKepuasan)
                                        <a href="{{ route('dosen-konseling.pengajuan.downloadSurvei', $pengajuan->id_konseling) }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold uppercase rounded-lg shadow-sm transition">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                            Download Bukti
                                        </a>
                                    @endif
                                </div>

                                @if($pengajuan->surveiKepuasan)
                                    <div class="bg-white p-5 rounded-xl border border-emerald-100 space-y-4">
                                        {{-- Rating --}}
                                        <div class="flex items-center gap-2 mb-4">
                                            <span class="text-sm font-bold text-gray-600">Rating:</span>
                                            <div class="flex text-yellow-400">
                                                @for($i=1; $i<=5; $i++)
                                                    <svg class="w-5 h-5 {{ $i <= $pengajuan->surveiKepuasan->rating_kepuasan ? 'fill-current' : 'text-gray-200 fill-current' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                                @endfor
                                            </div>
                                        </div>
                                        
                                        <div class="space-y-3">
                                            <div><span class="text-xs font-bold text-gray-400 uppercase">Pemahaman Baru</span><p class="text-sm text-gray-800">{{ $pengajuan->surveiKepuasan->pemahaman_baru }}</p></div>
                                            <div><span class="text-xs font-bold text-gray-400 uppercase">Perasaan</span><p class="text-sm text-gray-800">{{ $pengajuan->surveiKepuasan->perasaan }}</p></div>
                                            <div><span class="text-xs font-bold text-gray-400 uppercase">Tindakan</span><p class="text-sm text-gray-800">{{ $pengajuan->surveiKepuasan->tindakan }}</p></div>
                                        </div>
                                    </div>
                                @else
                                    <div class="text-center py-6 text-gray-400 text-sm bg-white rounded-xl border border-emerald-100 border-dashed">
                                        Mahasiswa belum mengisi survei kepuasan.
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                </div>

                {{-- KOLOM KANAN (SIDEBAR): Profil & Info --}}
                <div class="lg:col-span-1 space-y-6">
                    
                    {{-- CARD PROFIL --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden sticky top-6">
                        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">Profil Mahasiswa</h3>
                        </div>
                        <div class="p-6 text-center">
                            <div class="w-20 h-20 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4 border-4 border-white shadow-sm">
                                {{ strtoupper(substr($pengajuan->mahasiswa->user->name ?? 'M', 0, 1)) }}
                            </div>
                            <h4 class="text-lg font-bold text-gray-900 leading-tight">{{ $pengajuan->mahasiswa->user->name ?? 'Nama Tidak Ada' }}</h4>
                            <p class="text-sm text-indigo-600 font-mono mt-1">{{ $pengajuan->nim_mahasiswa }}</p>
                            
                            <div class="mt-6 space-y-4 text-left">
                                <div class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase font-bold">Program Studi</p>
                                        <p class="text-sm font-medium text-gray-800">{{ $pengajuan->mahasiswa->prodi->nm_prodi ?? '-' }}</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase font-bold">Kontak</p>
                                        <p class="text-sm font-medium text-gray-800">{{ $pengajuan->mahasiswa->no_hp ?? '-' }}</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase font-bold">Email</p>
                                        <p class="text-sm font-medium text-gray-800 truncate w-40">{{ $pengajuan->mahasiswa->email ?? '-' }}</p>
                                    </div>
                                </div>
                                @if($pengajuan->persetujuan_diberikan_pada)
                                <div class="flex items-start gap-3 pt-3 border-t border-gray-100">
                                    <svg class="w-5 h-5 text-emerald-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase font-bold">Diverifikasi Pada</p>
                                        <p class="text-sm font-medium text-emerald-600">{{ \Carbon\Carbon::parse($pengajuan->persetujuan_diberikan_pada)->format('d M Y, H:i') }}</p>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

    {{-- SCRIPT INTERAKTIF FORM --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const statusSelect = document.getElementById('status_konseling');
            const alasanDiv = document.getElementById('alasan-penolakan-div');
            const alasanInput = document.getElementById('alasan_penolakan');

            if(statusSelect) {
                statusSelect.addEventListener('change', function() {
                    if (this.value === 'Ditolak' || this.value === 'Perlu Revisi') {
                        alasanDiv.classList.remove('hidden');
                        alasanInput.setAttribute('required', 'required');
                        alasanInput.focus();
                    } else {
                        alasanDiv.classList.add('hidden');
                        alasanInput.removeAttribute('required');
                        alasanInput.value = ''; // Clear value if hidden
                    }
                });
            }
        });
    </script>
</x-app-layout>