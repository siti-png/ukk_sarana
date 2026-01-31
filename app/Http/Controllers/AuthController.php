<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Siswa;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        // If already logged in via session, redirect to appropriate dashboard
        if (session('user_type') === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        if (session('user_type') === 'siswa' && session()->has('siswa_id')) {
            return redirect()->route('siswa.dashboard');
        }
        // Provide available kelas options for the siswa login form to ensure values match DB
        try {
            $kelasOptions = \App\Models\Siswa::select('kelas')->distinct()->orderBy('kelas')->pluck('kelas');
        } catch (\Throwable $e) {
            $kelasOptions = collect([]);
        }

        return view('auth.login', compact('kelasOptions'));
    }

    public function loginAdmin(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Authenticate against users table using `name` as username
        $user = User::where('name', $data['username'])->first();
        if ($user && Hash::check($data['password'], $user->password)) {
            session(['user_type' => 'admin', 'admin_username' => $user->name, 'admin_id' => $user->id]);
            // redirect admin to /home (home controller) as requested
            return redirect()->route('home.index');
        }

        return back()->withErrors(['admin' => 'Credensial admin salah.'])->withInput();
    }

    public function loginSiswa(Request $request)
    {
        $data = $request->validate([
            'nis' => 'required|string',
            'kelas' => 'required|string',
        ]);
        // Normalize inputs: trim whitespace
        $nisInput = trim($data['nis']);
        $kelasInput = trim($data['kelas']);

        // Find siswa by nis first
        $siswa = Siswa::where('nis', $nisInput)->first();
        if (!$siswa) {
            return back()->withErrors(['siswa' => 'NIS tidak ditemukan.'])->withInput();
        }

        // If kelas in DB is null/empty, populate it with the provided kelas
        if (empty(trim($siswa->kelas ?? ''))) {
            $siswa->kelas = $kelasInput;
            $siswa->save();
        } else {
            // if kelas exists in DB, require case-insensitive match
            if (strtolower(trim($siswa->kelas)) !== strtolower($kelasInput)) {
                return back()->withErrors(['siswa' => 'NIS dan kelas tidak cocok.'])->withInput();
            }
        }

        // Set session data including whether siswa is class admin
        session([
            'user_type' => 'siswa',
            'siswa_id' => $siswa->id,
            'siswa_nama' => $siswa->nama,
            'kelas' => $siswa->kelas,
            'is_kelas_admin' => (bool) $siswa->is_kelas_admin,
            'user_role' => $siswa->is_kelas_admin ? 'kelas_admin' : 'siswa',
        ]);

        return redirect()->route('siswa.dashboard');
    }

    public function logout(Request $request)
{
    // If using Laravel Auth, log out from guard as well
    try { \Illuminate\Support\Facades\Auth::logout(); } catch (\Throwable $e) {}

    // Invalidate session and regenerate CSRF token
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
}
}
