<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Pagination\LengthAwarePaginator;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nip', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('role', 'like', "%{$search}%");
            });
        }

        $sortBy = $request->get('sortBy', 'name');
        $sortDirection = $request->get('sortDirection', 'asc');

        $allowedSorts = ['nip', 'name', 'email', 'role'];
        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'name';
        }
        if (!in_array(strtolower($sortDirection), ['asc', 'desc'])) {
            $sortDirection = 'asc';
        }

        $query->orderBy($sortBy, $sortDirection);

        $perPage = $request->get('perPage', 10);
        if ($perPage === 'all') {
            $allUsers = $query->get();
            $page = $request->get('page', 1);
            $perPage = $allUsers->count();
            $users = new LengthAwarePaginator(
                $allUsers->forPage($page, $perPage),
                $allUsers->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
        } else {
            $perPage = intval($perPage) > 0 ? intval($perPage) : 10;
            $users = $query->paginate($perPage)->appends($request->except('page'));
        }

        $totalUser = User::count(); 

        return view('admin.users.index', compact('users', 'sortBy', 'sortDirection', 'perPage', 'totalUser'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|regex:/^[0-9]+$/|unique:users',
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'role' => 'required|in:Admin,Arsiparis,Pegawai,Kepala Balai,Pejabat Pembuat Komitmen,Satuan Pengawas Internal,Pejabat Pelaporan',
            'password' => 'required|confirmed|min:8',
        ]);

        User::create([
            'nip' => $request->nip,
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($request->password),
            'is_active' => true,
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function toggle($id)
    {
        $user = User::findOrFail($id);
        $user->is_active = !$user->is_active;
        $user->save();

        return redirect()->back()->with('success', 'Status pengguna berhasil diubah.');
    }
    
    public function edit(User $user)
    {
        // Kirim data user dan daftar role ke view edit
        $roles = ['Admin', 'Arsiparis', 'Pegawai', 'Kepala Balai', 'Pejabat Pembuat Komitmen', 'Satuan Pengawas Internal', 'Pejabat Pelaporan']; // sesuaikan role
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|string',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Update role
        $user->role = $request->role;

        // Update password jika diisi
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return redirect()->route('users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }
}