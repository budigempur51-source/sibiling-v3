<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <h2 class="font-bold text-xl text-gray-800 leading-tight">
                {{ __('Manajemen Data Mahasiswa') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- FILTER CARD --}}
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
                <form method="GET" action="{{ route('admin.mahasiswa.index') }}">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                        
                        {{-- Search --}}
                        <div class="md:col-span-1">
                            <label for="search" class="block text-xs font-semibold text-gray-500 uppercase mb-1">Cari Data</label>
                            <input type="text" name="search" id="search" value="{{ request('search') }}" 
                                class="w-full rounded-lg border-gray-300 bg-gray-50 text-sm focus:border-indigo-500 shadow-sm" 
                                placeholder="NIM, Nama...">
                        </div>

                        {{-- Prodi --}}
                        <div>
                            <label for="prodi" class="block text-xs font-semibold text-gray-500 uppercase mb-1">Program Studi</label>
                            <select name="prodi" id="prodi" onchange="this.form.submit()" 
                                class="w-full rounded-lg border-gray-300 bg-gray-50 text-sm focus:border-indigo-500 shadow-sm">
                                <option value="">Semua Prodi</option>
                                @foreach($listProdi as $prodi)
                                    <option value="{{ $prodi->id_prodi }}" {{ request('prodi') == $prodi->id_prodi ? 'selected' : '' }}>
                                        {{ $prodi->nm_prodi }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Angkatan --}}
                        <div>
                            <label for="angkatan" class="block text-xs font-semibold text-gray-500 uppercase mb-1">Angkatan</label>
                            <select name="angkatan" id="angkatan" onchange="this.form.submit()" 
                                class="w-full rounded-lg border-gray-300 bg-gray-50 text-sm focus:border-indigo-500 shadow-sm">
                                <option value="">Semua Angkatan</option>
                                @foreach($listAngkatan as $thn)
                                    <option value="{{ $thn }}" {{ request('angkatan') == $thn ? 'selected' : '' }}>
                                        {{ $thn }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Status (FIXED DATA HURUF) --}}
                        <div>
                            <label for="status" class="block text-xs font-semibold text-gray-500 uppercase mb-1">Status</label>
                            <select name="status" id="status" onchange="this.form.submit()" 
                                class="w-full rounded-lg border-gray-300 bg-gray-50 text-sm focus:border-indigo-500 shadow-sm">
                                <option value="">Semua Status</option>
                                @foreach($listStatus as $st)
                                    @php
                                        // Mapping Data SQL kamu: A, L, N, K, M, D, C
                                        $label = match(strtoupper(trim($st))) {
                                            'A' => 'Aktif',
                                            'L' => 'Lulus',
                                            'N' => 'Non-Aktif',
                                            'K' => 'Keluar / Mengundurkan Diri',
                                            'C' => 'Cuti',
                                            'D' => 'Drop Out',
                                            'M' => 'Mutasi',
                                            '0' => 'Data Rusak (0)',
                                            default => $st
                                        };
                                    @endphp
                                    <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>
                                        {{ $st }} - {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>
                    
                    @if(request()->anyFilled(['search', 'prodi', 'angkatan', 'status']))
                        <div class="mt-3 text-right">
                            <a href="{{ route('admin.mahasiswa.index') }}" class="text-xs text-red-600 hover:underline">
                                &times; Reset Filter
                            </a>
                        </div>
                    @endif
                </form>
            </div>

            {{-- TABLE DATA --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-200">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Mahasiswa</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Prodi & Angkatan</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Dosen Wali</th>
                                <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($mahasiswa as $mhs)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-bold text-gray-900">{{ $mhs->nm_mhs }}</div>
                                        <div class="text-xs text-indigo-600 font-mono">{{ $mhs->nim }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900">{{ $mhs->prodi->nm_prodi ?? '-' }}</div>
                                        <div class="text-xs text-gray-500">{{ $mhs->angkatan }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $mhs->dosenWali->nm_dos ?? 'Belum Ada PA' }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @php
                                            $st = strtoupper(trim($mhs->stat_mhs));
                                            $badgeColor = match($st) {
                                                'A' => 'bg-green-100 text-green-800',
                                                'L' => 'bg-blue-100 text-blue-800',
                                                'N' => 'bg-gray-100 text-gray-800',
                                                'C' => 'bg-yellow-100 text-yellow-800',
                                                default => 'bg-red-100 text-red-800'
                                            };
                                            $textStatus = match($st) {
                                                'A' => 'Aktif', 'L' => 'Lulus', 'N' => 'Non-Aktif',
                                                'K' => 'Keluar', 'C' => 'Cuti', 'D' => 'DO', 'M' => 'Mutasi',
                                                default => $st
                                            };
                                        @endphp
                                        <span class="px-3 py-1 text-xs font-bold rounded-full {{ $badgeColor }}">
                                            {{ $textStatus }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <a href="{{ route('admin.mahasiswa.show', $mhs->nim) }}" class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 px-3 py-1 rounded border border-indigo-100">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">Data Tidak Ditemukan</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                    {{ $mahasiswa->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>