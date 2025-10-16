<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LoginController extends Controller
{
    /**
     * Tampilkan form login
     */
    public function showLoginForm()
    {
        logger('Akses login', ['user' => Auth::user()]);

        if (Auth::check()) {
            logger('Sudah login, redirecting...');
            return $this->redirectByRole(Auth::user()->role);
        }

        logger('Belum login, tampilkan halaman login');
        return view('auth.login');
    }

    /**
     * Proses login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nip' => ['required', 'string'],
            'password' => ['required'],
        ]);

        // Ambil data user berdasarkan NIP
        $user = User::where('nip', $credentials['nip'])->first();

        if ($user) {
            if (!$user->is_active) {
                return back()->withErrors([
                    'nip' => 'Akun Anda telah dinonaktifkan. Silakan hubungi admin.',
                ])->onlyInput('nip');
            }

            // Coba login dengan tambahan cek is_active
            if (Auth::attempt([
                'nip' => $credentials['nip'],
                'password' => $credentials['password'],
                'is_active' => true,
            ])) {
                $request->session()->regenerate();

                $user = Auth::user();
                return $this->redirectByRole($user->role);
            }
        }

        // Gagal login
        return back()->withErrors([
            'nip' => 'NIP atau password salah.',
        ])->onlyInput('nip');
    }

    /**
     * Proses logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    /**
     * Redirect berdasarkan role
     */
    protected function redirectByRole(string $role)
    {
        return match ($role) {
            'Admin' => redirect()->intended('/admin/dashboard'),
            'Arsiparis' => redirect()->intended('/arsiparis/dashboard'),
            'Pegawai' => redirect()->intended('/pegawai/dashboard'),
            'Kepala Balai', 
            'Pejabat Pembuat Komitmen', 
            'Satuan Pengawas Internal', 
            'Pejabat Pelaporan' => redirect()->intended('/pimpinan/dashboard'),
            default => $this->handleUnknownRole(),
        };
    }

    /**
     * Handle role tidak dikenali
     */
    protected function handleUnknownRole()
    {
        Auth::logout();
        return redirect()->route('login')->withErrors(['role' => 'Role tidak dikenali.']);
    }
}
