<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Mahasiswa::query()->with(['prodi', 'dosenWali']); 

        // Filter Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nm_mhs', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter Prodi
        if ($request->filled('prodi')) {
            $query->where('id_prodi', $request->prodi);
        }

        // Filter Angkatan
        if ($request->filled('angkatan')) {
            $query->where('angkatan', $request->angkatan);
        }

        // Filter Status (STRING)
        if ($request->filled('status')) {
            $query->where('stat_mhs', $request->status);
        }

        // Pagination
        $mahasiswa = $query->orderBy('angkatan', 'desc')
                           ->orderBy('nm_mhs', 'asc')
                           ->paginate(10)
                           ->withQueryString();

        // Data Dropdown
        $listProdi = Prodi::orderBy('nm_prodi', 'asc')->get();
        
        $listAngkatan = DB::table('mahasiswa')
            ->select('angkatan')
            ->whereNotNull('angkatan')
            ->distinct()
            ->orderBy('angkatan', 'desc')
            ->pluck('angkatan');

        // AMBIL STATUS (Distinct STRING)
        // Data di SQL kamu: A, L, N, K, D, M, C
        $listStatus = DB::table('mahasiswa')
            ->select('stat_mhs')
            ->whereNotNull('stat_mhs')
            ->where('stat_mhs', '!=', '')
            ->distinct()
            ->orderBy('stat_mhs', 'asc')
            ->pluck('stat_mhs');

        return view('admin.mahasiswa.index', compact('mahasiswa', 'listProdi', 'listAngkatan', 'listStatus'));
    }

    public function create() { return view('admin.mahasiswa.create'); }
    
    public function show(Mahasiswa $mahasiswa) {
        $mahasiswa->load(['prodi', 'dosenWali']);
        return view('admin.mahasiswa.show', compact('mahasiswa'));
    }

    public function edit(Mahasiswa $mahasiswa) {
        $listProdi = Prodi::orderBy('nm_prodi', 'asc')->get();
        return view('admin.mahasiswa.edit', compact('mahasiswa', 'listProdi'));
    }
}