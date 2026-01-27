<aside
    x-cloak
    :class="{
        'translate-x-0': mobileOpen,
        '-translate-x-full': !mobileOpen,
        'w-64 lg:w-72': sidebarOpen,
        'w-[5.5rem]': !sidebarOpen /* Saya sesuaikan lebarnya sedikit (88px) biar pas */
    }"
    class="fixed inset-y-0 left-0 z-50 flex flex-col bg-gradient-to-b from-[#047857] to-[#064e3b] text-white transition-all duration-300 ease-in-out shadow-2xl lg:static lg:translate-x-0 border-r border-white/10">

    {{-- 1. SIDEBAR HEADER (LOGO) --}}
    <div class="h-16 lg:h-20 flex items-center relative border-b border-white/10 shrink-0 transition-all duration-300"
         :class="sidebarOpen ? 'justify-start px-4 lg:px-6' : 'justify-center px-0'">
        
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 overflow-hidden">
            {{-- Logo Image (Ukuran disesuaikan saat kecil) --}}
            <div class="relative flex items-center justify-center bg-white rounded-xl shadow-lg ring-2 ring-white/20 shrink-0 transform transition hover:scale-105"
                 :class="sidebarOpen ? 'w-10 h-10' : 'w-9 h-9'"> {{-- Saat tutup jadi w-9 --}}
                <img src="{{ asset('images/logo-ubbg.png') }}" alt="Logo" class="object-contain" :class="sidebarOpen ? 'w-6 h-6' : 'w-5 h-5'">
            </div>
            
            {{-- Text SIBILING (Hanya muncul jika sidebar terbuka) --}}
            <div x-show="sidebarOpen" 
                 x-transition:enter="transition ease-out duration-200 delay-100"
                 x-transition:enter-start="opacity-0 -translate-x-2"
                 x-transition:enter-end="opacity-100 translate-x-0"
                 class="flex flex-col whitespace-nowrap">
                <span class="text-lg lg:text-xl font-extrabold tracking-tight text-white leading-none drop-shadow-md">SIBILING</span>
                <span class="text-[9px] lg:text-[10px] text-emerald-200 font-medium tracking-widest uppercase mt-0.5">SISTEM BK</span>
            </div>
        </a>

        {{-- Toggle Button (Desktop Only) --}}
        <button @click="sidebarOpen = !sidebarOpen" 
                class="absolute -right-3 top-1/2 -translate-y-1/2 bg-white text-emerald-700 p-1 rounded-full shadow-md border border-emerald-100 hover:bg-emerald-50 transition hidden lg:flex z-50">
            <svg class="w-3 h-3 transition-transform duration-300" :class="{'rotate-180': !sidebarOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </button>
    </div>

    {{-- 2. NAVIGATION MENU --}}
    <nav class="flex-1 overflow-y-auto overflow-x-hidden py-4 space-y-1 custom-scrollbar">
        
        @php
            function getMenuClasses($routeName) {
                return request()->routeIs($routeName) 
                    ? 'text-yellow-400' 
                    : 'text-emerald-300 group-hover:text-white';
            }
            function getIndicator($routeName) {
                return request()->routeIs($routeName);
            }
        @endphp

        {{-- DASHBOARD --}}
        <a href="{{ route('dashboard') }}" 
           class="group flex transition-all duration-300 relative mx-2 rounded-xl hover:bg-white/10"
           :class="sidebarOpen ? 'flex-row items-center justify-start px-3 py-3' : 'flex-col items-center justify-center py-3 px-1'">
           
           <svg class="transition-colors duration-300 {{ getMenuClasses('dashboard') }}" 
                :class="sidebarOpen ? 'w-6 h-6' : 'w-6 h-6 mb-1'"
                fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
           
           <span class="transition-all duration-300 font-medium"
                 :class="sidebarOpen ? 'ml-3 text-sm' : 'text-[9px] tracking-tight text-center leading-tight text-emerald-100 w-full break-words'">
                 Dashboard
           </span>
           @if(getIndicator('dashboard')) <div class="absolute inset-y-0 left-0 w-1 bg-yellow-400 rounded-r-full" x-show="sidebarOpen"></div> @endif
        </a>

        {{-- === ROLE: DOSEN === --}}
        @if(Auth::user()->dosen && !Auth::user()->hasRole('warek'))
            <div class="px-4 mt-4 mb-2 text-emerald-300/60 font-bold uppercase tracking-widest transition-all duration-300"
                 :class="sidebarOpen ? 'text-[10px] text-left' : 'text-[8px] text-center border-t border-white/10 pt-2'">
                 <span x-text="sidebarOpen ? 'Layanan Dosen' : 'Dosen'"></span>
            </div>

            <a href="{{ route('dosen.curhat.index') }}" class="group flex transition-all duration-300 relative mx-2 rounded-xl hover:bg-white/10"
               :class="sidebarOpen ? 'flex-row items-center justify-start px-3 py-3' : 'flex-col items-center justify-center py-3 px-1'">
                <svg class="shrink-0 {{ getMenuClasses('dosen.curhat.index') }}" :class="sidebarOpen ? 'w-6 h-6' : 'w-6 h-6 mb-1'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"></path></svg>
                <span class="transition-all duration-300 font-medium" :class="sidebarOpen ? 'ml-3 text-sm' : 'text-[9px] tracking-tight text-center leading-tight w-full break-words'">Konseling</span>
                @if(getIndicator('dosen.curhat.index')) <div class="absolute inset-y-0 left-0 w-1 bg-yellow-400 rounded-r-full" x-show="sidebarOpen"></div> @endif
            </a>
            
            <a href="{{ route('dosen.curhat.riwayat') }}" class="group flex transition-all duration-300 relative mx-2 rounded-xl hover:bg-white/10"
               :class="sidebarOpen ? 'flex-row items-center justify-start px-3 py-3' : 'flex-col items-center justify-center py-3 px-1'">
                <svg class="shrink-0 {{ getMenuClasses('dosen.curhat.riwayat') }}" :class="sidebarOpen ? 'w-6 h-6' : 'w-6 h-6 mb-1'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="transition-all duration-300 font-medium" :class="sidebarOpen ? 'ml-3 text-sm' : 'text-[9px] tracking-tight text-center leading-tight w-full break-words'">Riwayat</span>
                @if(getIndicator('dosen.curhat.riwayat')) <div class="absolute inset-y-0 left-0 w-1 bg-yellow-400 rounded-r-full" x-show="sidebarOpen"></div> @endif
            </a>
        @endif

        {{-- === ROLE: MAHASISWA === --}}
        @role('mahasiswa')
            <div class="px-4 mt-4 mb-2 text-emerald-300/60 font-bold uppercase tracking-widest transition-all duration-300"
                 :class="sidebarOpen ? 'text-[10px] text-left' : 'text-[8px] text-center border-t border-white/10 pt-2'">
                 <span x-text="sidebarOpen ? 'Menu Mahasiswa' : 'MHS'"></span>
            </div>

            <a href="{{ route('mahasiswa.pengajuan.create') }}" class="group flex transition-all duration-300 relative mx-2 rounded-xl hover:bg-white/10"
               :class="sidebarOpen ? 'flex-row items-center justify-start px-3 py-3' : 'flex-col items-center justify-center py-3 px-1'">
                <svg class="shrink-0 {{ getMenuClasses('mahasiswa.pengajuan.*') }}" :class="sidebarOpen ? 'w-6 h-6' : 'w-6 h-6 mb-1'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="transition-all duration-300 font-medium" :class="sidebarOpen ? 'ml-3 text-sm' : 'text-[9px] tracking-tight text-center leading-tight w-full break-words'">Pengajuan</span>
                @if(getIndicator('mahasiswa.pengajuan.*')) <div class="absolute inset-y-0 left-0 w-1 bg-yellow-400 rounded-r-full" x-show="sidebarOpen"></div> @endif
            </a>

            <a href="{{ route('mahasiswa.riwayat.index') }}" class="group flex transition-all duration-300 relative mx-2 rounded-xl hover:bg-white/10"
               :class="sidebarOpen ? 'flex-row items-center justify-start px-3 py-3' : 'flex-col items-center justify-center py-3 px-1'">
                <svg class="shrink-0 {{ getMenuClasses('mahasiswa.riwayat.*') }}" :class="sidebarOpen ? 'w-6 h-6' : 'w-6 h-6 mb-1'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                <span class="transition-all duration-300 font-medium" :class="sidebarOpen ? 'ml-3 text-sm' : 'text-[9px] tracking-tight text-center leading-tight w-full break-words'">Riwayat</span>
                @if(getIndicator('mahasiswa.riwayat.*')) <div class="absolute inset-y-0 left-0 w-1 bg-yellow-400 rounded-r-full" x-show="sidebarOpen"></div> @endif
            </a>
        @endrole

        {{-- === ROLE: DOSEN KONSELING === --}}
        @role('dosen_konseling')
            <div class="px-4 mt-4 mb-2 text-emerald-300/60 font-bold uppercase tracking-widest transition-all duration-300"
                 :class="sidebarOpen ? 'text-[10px] text-left' : 'text-[8px] text-center border-t border-white/10 pt-2'">
                 <span x-text="sidebarOpen ? 'Konselor / BK' : 'BK'"></span>
            </div>
            
            <a href="{{ route('dosen-konseling.pengajuan.index') }}" class="group flex transition-all duration-300 relative mx-2 rounded-xl hover:bg-white/10"
               :class="sidebarOpen ? 'flex-row items-center justify-start px-3 py-3' : 'flex-col items-center justify-center py-3 px-1'">
                <svg class="shrink-0 {{ getMenuClasses('dosen-konseling.pengajuan.*') }}" :class="sidebarOpen ? 'w-6 h-6' : 'w-6 h-6 mb-1'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                <span class="transition-all duration-300 font-medium" :class="sidebarOpen ? 'ml-3 text-sm' : 'text-[9px] tracking-tight text-center leading-tight w-full break-words'">Pengajuan</span>
                @if(getIndicator('dosen-konseling.pengajuan.*')) <div class="absolute inset-y-0 left-0 w-1 bg-yellow-400 rounded-r-full" x-show="sidebarOpen"></div> @endif
            </a>

            <a href="{{ route('dosen-konseling.jadwal.index') }}" class="group flex transition-all duration-300 relative mx-2 rounded-xl hover:bg-white/10"
               :class="sidebarOpen ? 'flex-row items-center justify-start px-3 py-3' : 'flex-col items-center justify-center py-3 px-1'">
                <svg class="shrink-0 {{ getMenuClasses('dosen-konseling.jadwal.*') }}" :class="sidebarOpen ? 'w-6 h-6' : 'w-6 h-6 mb-1'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span class="transition-all duration-300 font-medium" :class="sidebarOpen ? 'ml-3 text-sm' : 'text-[9px] tracking-tight text-center leading-tight w-full break-words'">Jadwal</span>
                @if(getIndicator('dosen-konseling.jadwal.*')) <div class="absolute inset-y-0 left-0 w-1 bg-yellow-400 rounded-r-full" x-show="sidebarOpen"></div> @endif
            </a>

            <a href="{{ route('dosen-konseling.kasus.index') }}" class="group flex transition-all duration-300 relative mx-2 rounded-xl hover:bg-white/10"
               :class="sidebarOpen ? 'flex-row items-center justify-start px-3 py-3' : 'flex-col items-center justify-center py-3 px-1'">
                <svg class="shrink-0 {{ getMenuClasses('dosen-konseling.kasus.*') }}" :class="sidebarOpen ? 'w-6 h-6' : 'w-6 h-6 mb-1'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                <span class="transition-all duration-300 font-medium" :class="sidebarOpen ? 'ml-3 text-sm' : 'text-[9px] tracking-tight text-center leading-tight w-full break-words'">Data Kasus</span>
                @if(getIndicator('dosen-konseling.kasus.*')) <div class="absolute inset-y-0 left-0 w-1 bg-yellow-400 rounded-r-full" x-show="sidebarOpen"></div> @endif
            </a>
        @endrole

        {{-- === ROLE: DOSEN PEMBIMBING === --}}
        @role('dosen_pembimbing')
            <div class="px-4 mt-4 mb-2 text-emerald-300/60 font-bold uppercase tracking-widest transition-all duration-300"
                 :class="sidebarOpen ? 'text-[10px] text-left' : 'text-[8px] text-center border-t border-white/10 pt-2'">
                 <span x-text="sidebarOpen ? 'Dosen PA' : 'PA'"></span>
            </div>

            <a href="{{ route('dosen-pembimbing.mahasiswa') }}" class="group flex transition-all duration-300 relative mx-2 rounded-xl hover:bg-white/10"
               :class="sidebarOpen ? 'flex-row items-center justify-start px-3 py-3' : 'flex-col items-center justify-center py-3 px-1'">
                <svg class="shrink-0 {{ getMenuClasses('dosen-pembimbing.mahasiswa') }}" :class="sidebarOpen ? 'w-6 h-6' : 'w-6 h-6 mb-1'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <span class="transition-all duration-300 font-medium" :class="sidebarOpen ? 'ml-3 text-sm' : 'text-[9px] tracking-tight text-center leading-tight w-full break-words'">Mahasiswa</span>
                @if(getIndicator('dosen-pembimbing.mahasiswa')) <div class="absolute inset-y-0 left-0 w-1 bg-yellow-400 rounded-r-full" x-show="sidebarOpen"></div> @endif
            </a>

            <a href="{{ route('dosen-pembimbing.rekomendasi.index') }}" class="group flex transition-all duration-300 relative mx-2 rounded-xl hover:bg-white/10"
               :class="sidebarOpen ? 'flex-row items-center justify-start px-3 py-3' : 'flex-col items-center justify-center py-3 px-1'">
                <svg class="shrink-0 {{ getMenuClasses('dosen-pembimbing.rekomendasi.*') }}" :class="sidebarOpen ? 'w-6 h-6' : 'w-6 h-6 mb-1'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span class="transition-all duration-300 font-medium" :class="sidebarOpen ? 'ml-3 text-sm' : 'text-[9px] tracking-tight text-center leading-tight w-full break-words'">Rekomendasi</span>
                @if(getIndicator('dosen-pembimbing.rekomendasi.*')) <div class="absolute inset-y-0 left-0 w-1 bg-yellow-400 rounded-r-full" x-show="sidebarOpen"></div> @endif
            </a>
        @endrole

        {{-- === ROLE: ADMIN === --}}
        @role('admin')
            <div class="px-4 mt-4 mb-2 text-emerald-300/60 font-bold uppercase tracking-widest transition-all duration-300"
                 :class="sidebarOpen ? 'text-[10px] text-left' : 'text-[8px] text-center border-t border-white/10 pt-2'">
                 <span x-text="sidebarOpen ? 'Administrator' : 'Admin'"></span>
            </div>

            <a href="{{ route('admin.dosen.index') }}" class="group flex transition-all duration-300 relative mx-2 rounded-xl hover:bg-white/10"
               :class="sidebarOpen ? 'flex-row items-center justify-start px-3 py-3' : 'flex-col items-center justify-center py-3 px-1'">
                <svg class="shrink-0 {{ getMenuClasses('admin.dosen.*') }}" :class="sidebarOpen ? 'w-6 h-6' : 'w-6 h-6 mb-1'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <span class="transition-all duration-300 font-medium" :class="sidebarOpen ? 'ml-3 text-sm' : 'text-[9px] tracking-tight text-center leading-tight w-full break-words'">Dosen</span>
                @if(getIndicator('admin.dosen.*')) <div class="absolute inset-y-0 left-0 w-1 bg-yellow-400 rounded-r-full" x-show="sidebarOpen"></div> @endif
            </a>
            
            <a href="{{ route('admin.mahasiswa.index') }}" class="group flex transition-all duration-300 relative mx-2 rounded-xl hover:bg-white/10"
               :class="sidebarOpen ? 'flex-row items-center justify-start px-3 py-3' : 'flex-col items-center justify-center py-3 px-1'">
                <svg class="shrink-0 {{ getMenuClasses('admin.mahasiswa.*') }}" :class="sidebarOpen ? 'w-6 h-6' : 'w-6 h-6 mb-1'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <span class="transition-all duration-300 font-medium" :class="sidebarOpen ? 'ml-3 text-sm' : 'text-[9px] tracking-tight text-center leading-tight w-full break-words'">Mahasiswa</span>
                @if(getIndicator('admin.mahasiswa.*')) <div class="absolute inset-y-0 left-0 w-1 bg-yellow-400 rounded-r-full" x-show="sidebarOpen"></div> @endif
            </a>

            <a href="{{ route('admin.roles.index') }}" class="group flex transition-all duration-300 relative mx-2 rounded-xl hover:bg-white/10"
               :class="sidebarOpen ? 'flex-row items-center justify-start px-3 py-3' : 'flex-col items-center justify-center py-3 px-1'">
                <svg class="shrink-0 {{ getMenuClasses('admin.roles.*') }}" :class="sidebarOpen ? 'w-6 h-6' : 'w-6 h-6 mb-1'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span class="transition-all duration-300 font-medium" :class="sidebarOpen ? 'ml-3 text-sm' : 'text-[9px] tracking-tight text-center leading-tight w-full break-words'">Role</span>
                @if(getIndicator('admin.roles.*')) <div class="absolute inset-y-0 left-0 w-1 bg-yellow-400 rounded-r-full" x-show="sidebarOpen"></div> @endif
            </a>
        @endrole

        {{-- === ROLE: WAREK === --}}
        @role('warek')
            <div class="px-4 mt-4 mb-2 text-emerald-300/60 font-bold uppercase tracking-widest transition-all duration-300"
                 :class="sidebarOpen ? 'text-[10px] text-left' : 'text-[8px] text-center border-t border-white/10 pt-2'">
                 <span x-text="sidebarOpen ? 'Warek' : 'WR'"></span>
            </div>

            <a href="{{ route('warek.konseling.index') }}" class="group flex transition-all duration-300 relative mx-2 rounded-xl hover:bg-white/10"
               :class="sidebarOpen ? 'flex-row items-center justify-start px-3 py-3' : 'flex-col items-center justify-center py-3 px-1'">
                <svg class="shrink-0 {{ getMenuClasses('warek.konseling.index') }}" :class="sidebarOpen ? 'w-6 h-6' : 'w-6 h-6 mb-1'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                <span class="transition-all duration-300 font-medium" :class="sidebarOpen ? 'ml-3 text-sm' : 'text-[9px] tracking-tight text-center leading-tight w-full break-words'">Inbox</span>
                @if(getIndicator('warek.konseling.index')) <div class="absolute inset-y-0 left-0 w-1 bg-yellow-400 rounded-r-full" x-show="sidebarOpen"></div> @endif
            </a>

            <a href="{{ route('warek.konseling.riwayat') }}" class="group flex transition-all duration-300 relative mx-2 rounded-xl hover:bg-white/10"
               :class="sidebarOpen ? 'flex-row items-center justify-start px-3 py-3' : 'flex-col items-center justify-center py-3 px-1'">
                <svg class="shrink-0 {{ getMenuClasses('warek.konseling.riwayat') }}" :class="sidebarOpen ? 'w-6 h-6' : 'w-6 h-6 mb-1'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="transition-all duration-300 font-medium" :class="sidebarOpen ? 'ml-3 text-sm' : 'text-[9px] tracking-tight text-center leading-tight w-full break-words'">Arsip</span>
                @if(getIndicator('warek.konseling.riwayat')) <div class="absolute inset-y-0 left-0 w-1 bg-yellow-400 rounded-r-full" x-show="sidebarOpen"></div> @endif
            </a>
        @endrole

    </nav>

    {{-- 3. USER PROFILE (BOTTOM) --}}
    <div class="border-t border-white/10 bg-black/10 shrink-0">
        <div x-data="{ openProfile: false }" class="relative">
            
            {{-- Tombol Trigger --}}
            <button @click="openProfile = !openProfile" 
                    class="w-full flex items-center transition-all duration-200 outline-none hover:bg-white/10"
                    :class="sidebarOpen ? 'p-4 justify-start' : 'p-3 justify-center flex-col gap-1'">
                
                {{-- Avatar --}}
                <div class="relative shrink-0">
                    <img class="rounded-full object-cover border-2 border-emerald-300 shadow-md transition-all" 
                         :class="sidebarOpen ? 'w-10 h-10' : 'w-9 h-9'"
                         src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=6ee7b7&color=064e3b" 
                         alt="Avatar">
                    <div class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-green-400 border-2 border-emerald-900 rounded-full"></div>
                </div>
                
                {{-- Info User (Hanya Tampil saat Expanded) --}}
                <div x-show="sidebarOpen" class="ml-3 text-left overflow-hidden transition-opacity duration-200">
                    <p class="text-sm font-bold text-white truncate max-w-[140px]">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-emerald-200 uppercase tracking-wide truncate">
                         @foreach(Auth::user()->roles as $role)
                            {{ str_replace('_', ' ', $role->name) }}
                        @endforeach
                    </p>
                </div>
                
                {{-- Label kecil saat Collapsed --}}
                <div x-show="!sidebarOpen" class="text-[9px] text-emerald-100 font-medium mt-1">
                    Saya
                </div>

                {{-- Chevron Icon --}}
                <div x-show="sidebarOpen" class="ml-auto">
                    <svg class="w-4 h-4 text-emerald-300 transition-transform duration-200" :class="{'rotate-180': openProfile}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path></svg>
                </div>
            </button>

            {{-- Dropdown Profile (Floating Up) --}}
            <div x-show="openProfile" 
                 @click.away="openProfile = false"
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="transform opacity-0 scale-95 translate-y-2"
                 x-transition:enter-end="transform opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="transform opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="transform opacity-0 scale-95 translate-y-2"
                 class="absolute bottom-full mb-2 bg-white rounded-xl shadow-2xl border border-gray-100 py-1 overflow-hidden z-50 origin-bottom w-56"
                 :class="sidebarOpen ? 'left-2 right-2' : 'left-4 w-48'">
                
                {{-- Header Dropdown (Nama User) --}}
                <div class="px-4 py-3 border-b border-gray-100 bg-gray-50">
                    <p class="text-sm font-bold text-gray-800 truncate">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                </div>

                <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 transition">
                    <svg class="w-4 h-4 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Edit Profil
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition border-t border-gray-100">
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>

{{-- Style Tambahan untuk Scrollbar --}}
<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.2); border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(255, 255, 255, 0.4); }
</style>