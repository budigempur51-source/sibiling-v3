<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.dosen.index') }}" class="p-2 rounded-full hover:bg-gray-200 transition">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="font-bold text-xl text-gray-800 leading-tight">
                {{ __('Detail Data Dosen') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100">
                
                {{-- HEADER BANNER --}}
                <div class="bg-gradient-to-r from-indigo-500 to-blue-600 h-32 relative">
                    <div class="absolute bottom-0 left-0 w-full p-6 translate-y-12 flex items-end justify-between">
                        <div class="flex items-end gap-4">
                            {{-- Avatar Besar --}}
                            <div class="h-24 w-24 rounded-2xl bg-white p-1 shadow-lg">
                                <div class="h-full w-full rounded-xl bg-gray-100 flex items-center justify-center text-3xl font-bold text-indigo-600">
                                    {{ strtoupper(substr($dosen->nm_dos, 0, 1)) }}
                                </div>
                            </div>
                            <div class="mb-1">
                                <h1 class="text-2xl font-bold text-gray-900 drop-shadow-sm bg-white/80 px-2 rounded backdrop-blur-sm">{{ $dosen->nm_dos }}</h1>
                                <span class="text-sm font-medium text-white bg-black/20 px-2 py-0.5 rounded">
                                    NIDN: {{ $dosen->nidn }}
                                </span>
                            </div>
                        </div>
                        
                        {{-- Tombol Edit --}}
                        <div class="mb-1 hidden md:block">
                            <a href="{{ route('admin.dosen.edit', $dosen->nidn) }}" class="px-4 py-2 bg-white text-indigo-700 font-bold rounded-lg shadow-sm hover:bg-gray-50 transition border border-gray-200 text-sm">
                                Edit Profil
                            </a>
                        </div>
                    </div>
                </div>

                {{-- CONTENT BODY --}}
                <div class="pt-16 pb-8 px-8">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        
                        {{-- KOLOM KIRI: INFO AKADEMIK --}}
                        <div class="space-y-6">
                            <h3 class="text-lg font-bold text-gray-800 border-b pb-2">Informasi Akademik</h3>
                            
                            <div>
                                <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Program Studi (Homebase)</label>
                                <div class="mt-1 flex items-center gap-2">
                                    @if($dosen->prodi)
                                        <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold border border-blue-100">
                                            {{ $dosen->prodi->nm_prodi }}
                                        </span>
                                    @else
                                        <span class="text-gray-500 italic">- Belum ditentukan -</span>
                                    @endif
                                </div>
                            </div>

                            <div>
                                <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Jumlah Mahasiswa Bimbingan</label>
                                <p class="text-gray-800 font-medium text-lg mt-1">
                                    {{ $dosen->mahasiswaWali->count() }} <span class="text-sm text-gray-500 font-normal">Mahasiswa</span>
                                </p>
                            </div>
                        </div>

                        {{-- KOLOM KANAN: KONTAK --}}
                        <div class="space-y-6">
                            <h3 class="text-lg font-bold text-gray-800 border-b pb-2">Kontak & Akun</h3>
                            
                            <div class="grid grid-cols-1 gap-4">
                                <div class="bg-gray-50 p-3 rounded-lg border border-gray-100 flex items-center gap-3">
                                    <div class="bg-white p-2 rounded-full shadow-sm text-indigo-600">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500">Email Kampus</p>
                                        <p class="text-sm font-semibold text-gray-800">{{ $dosen->email_dos }}</p>
                                    </div>
                                </div>

                                <div class="bg-gray-50 p-3 rounded-lg border border-gray-100 flex items-center gap-3">
                                    <div class="bg-white p-2 rounded-full shadow-sm text-green-600">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500">Nomor Handphone</p>
                                        <p class="text-sm font-semibold text-gray-800">{{ $dosen->no_hp ?? '-' }}</p>
                                    </div>
                                </div>
                            </div>

                            {{-- Status User --}}
                            <div class="mt-4">
                                <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Status Akun Login</label>
                                <div class="mt-2">
                                    @if($dosen->user)
                                        <div class="flex items-center gap-2 text-green-600 bg-green-50 px-3 py-2 rounded-lg border border-green-100 w-fit">
                                            <span class="h-2 w-2 rounded-full bg-green-500"></span>
                                            <span class="text-sm font-bold">Terhubung ke User</span>
                                        </div>
                                    @else
                                        <div class="flex items-center gap-2 text-red-600 bg-red-50 px-3 py-2 rounded-lg border border-red-100 w-fit">
                                            <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                            <span class="text-sm font-bold">Belum Ada Akun</span>
                                        </div>
                                        <p class="text-xs text-red-500 mt-1">Dosen ini belum bisa login.</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>