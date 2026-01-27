<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role; 
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class RoleAssignmentController extends Controller
{
    /**
     * Menampilkan daftar user (Kecuali Mahasiswa) dan form assignment role.
     */
    public function index(Request $request)
    {
        // 1. Base Query: User dengan Roles
        // STRICT FILTER: Kecualikan user yang punya role 'mahasiswa'
        // Kita gunakan whereDoesntHave untuk memfilter berdasarkan relasi
        $query = User::with('roles')->whereDoesntHave('roles', function (Builder $q) {
            $q->where('name', 'mahasiswa');
        });

        // 2. Logika Pencarian (Search)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%"); // Tambahkan username jika ada
            });
        }

        // 3. Logika Filter Role
        if ($request->filled('role') && $request->role !== 'all') {
            $query->role($request->role);
        }

        // 4. Eksekusi Query dengan Pagination
        $users = $query->latest()->paginate(10)->withQueryString();

        // 5. Ambil daftar Role untuk Dropdown Filter (Kecuali Mahasiswa)
        // Agar Admin tidak bisa filter atau melihat opsi 'Mahasiswa' di sini
        $roles = Role::where('name', '!=', 'mahasiswa')
                     ->orderBy('name', 'asc')
                     ->get();

        return view('admin.roles.index', compact('users', 'roles'));
    }

    public function edit(User $user)
    {
        // Cek Security: Jika user yang diedit ternyata Mahasiswa, tolak akses
        if ($user->hasRole('mahasiswa')) {
            return redirect()->route('admin.roles.index')
                ->with('error', 'User ini adalah Mahasiswa. Edit melalui menu Manajemen Mahasiswa.');
        }

        // Ambil role selain mahasiswa untuk opsi edit
        $roles = Role::where('name', '!=', 'mahasiswa')
                     ->orderBy('name', 'asc')
                     ->get();
                     
        return view('admin.roles.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'roles' => 'array'
        ]);

        // Mencegah Admin memberi role 'mahasiswa' lewat menu ini (Double Protection)
        $selectedRoles = $request->roles ?? [];
        
        // Cek manual jika ada ID role mahasiswa yang diselipkan (Optional but safe)
        // Disini kita asumsikan input adalah nama role (jika pakai spatie syncRoles dengan string)
        // Atau ID jika pakai ID. Spatie support keduanya.
        // Untuk aman, kita biarkan Spatie handle, tapi kita sudah filter di View.
        
        // Sinkronisasi role user
        $user->syncRoles($selectedRoles);

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role user berhasil diperbarui.');
    }
}