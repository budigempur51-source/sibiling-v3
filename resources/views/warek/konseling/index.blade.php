<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-gray-800 leading-tight">
                {{ __('Kotak Masuk Pengajuan') }}
            </h2>
            <a href="{{ route('warek.dashboard') }}" class="text-sm font-medium text-gray-500 hover:text-gray-700">
                &larr; Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-200">
                {{-- HEADER BOX --}}
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                    <h3 class="font-bold text-gray-800 text-lg">Daftar Menunggu Tindakan</h3>
                    <span class="px-3 py-1 rounded-full bg-indigo-100 text-indigo-700 text-xs font-bold">
                        {{ $konseling->total() }} Item
                    </span>
                </div>

                {{-- 1. TAMPILAN DESKTOP (TABEL) - Disembunyikan di Mobile (hidden md:block) --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-white">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tgl Masuk</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Dosen Pengaju</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Masalah</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Jadwal</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Waktu</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($konseling as $item)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ $item->created_at->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-gray-900">{{ $item->user->name ?? 'Anonim' }}</div>
                                        <div class="text-xs text-gray-500">{{ $item->email_dosen }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ Str::limit($item->deskripsi_masalah, 40) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        @if($item->jadwal_konseling)
                                            {{ \Carbon\Carbon::parse($item->jadwal_konseling)->translatedFormat('d M Y') }}
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        @if($item->jadwal_konseling)
                                            {{ \Carbon\Carbon::parse($item->jadwal_konseling)->format('H:i') }} WIB
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($item->status_konseling == 'Menunggu Verifikasi')
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-yellow-100 text-yellow-800 border border-yellow-200">
                                                Menunggu Verifikasi
                                            </span>
                                        @elseif($item->status_konseling == 'Dijadwalkan')
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-blue-100 text-blue-800 border border-blue-200">
                                                Terjadwal
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="{{ route('warek.konseling.show', $item->id_konseling_dosen) }}" 
                                           class="inline-flex items-center px-3 py-1.5 bg-indigo-600 text-white text-xs font-bold rounded hover:bg-indigo-700 transition shadow-sm">
                                            Proses
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                                        Inbox bersih. Tidak ada pengajuan baru.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- 2. TAMPILAN MOBILE (KARTU) - Hanya muncul di Mobile (md:hidden) --}}
                <div class="md:hidden bg-gray-50 p-4 space-y-4">
                    @forelse($konseling as $item)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 flex flex-col gap-3">
                            {{-- Header Kartu: Nama & Status --}}
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="font-bold text-gray-900 text-sm">{{ $item->user->name ?? 'Anonim' }}</h4>
                                    <p class="text-xs text-gray-500">{{ $item->created_at->format('d M Y') }}</p>
                                </div>
                                @if($item->status_konseling == 'Menunggu Verifikasi')
                                    <span class="px-2 py-1 text-[10px] font-bold rounded-full bg-yellow-100 text-yellow-800 border border-yellow-200">
                                        Menunggu
                                    </span>
                                @elseif($item->status_konseling == 'Dijadwalkan')
                                    <span class="px-2 py-1 text-[10px] font-bold rounded-full bg-blue-100 text-blue-800 border border-blue-200">
                                        Terjadwal
                                    </span>
                                @endif
                            </div>

                            {{-- Body Kartu: Masalah --}}
                            <div class="text-sm text-gray-600 bg-gray-50 p-2 rounded border border-gray-100">
                                <span class="font-semibold text-gray-400 text-xs block mb-1">Masalah:</span>
                                {{ Str::limit($item->deskripsi_masalah, 60) }}
                            </div>

                            {{-- Info Jadwal (Jika Ada) --}}
                            @if($item->jadwal_konseling)
                            <div class="flex items-center gap-3 text-xs text-gray-600 border-t border-gray-100 pt-2">
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    {{ \Carbon\Carbon::parse($item->jadwal_konseling)->format('d M Y') }}
                                </div>
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    {{ \Carbon\Carbon::parse($item->jadwal_konseling)->format('H:i') }} WIB
                                </div>
                            </div>
                            @endif

                            {{-- Footer Kartu: Tombol Aksi --}}
                            <a href="{{ route('warek.konseling.show', $item->id_konseling_dosen) }}" 
                               class="mt-1 w-full flex justify-center items-center px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-700 transition shadow-sm">
                                Proses Pengajuan
                            </a>
                        </div>
                    @empty
                        <div class="text-center py-10 text-gray-400">
                            <svg class="w-12 h-12 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <p class="text-sm">Inbox bersih.</p>
                        </div>
                    @endforelse
                </div>
                
                {{-- Pagination --}}
                <div class="p-4 bg-white border-t border-gray-100">
                    {{ $konseling->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>