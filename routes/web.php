<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\homecontroller;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\SaranaController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    // if already logged in via session, redirect to appropriate dashboard
    if (session('user_type') === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    if (session('user_type') === 'siswa' && session()->has('siswa_id')) {
        return redirect()->route('siswa.dashboard');
    }
    return redirect()->route('login');
});

// Simple dashboards (session-based checks)
Route::get('/admin/dashboard', function () {
    if (session('user_type') !== 'admin') {
        return redirect()->route('login');
    }
    $pengaduans = \App\Models\Pengaduan::with('kategori', 'siswa')
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get();
    return view('admin.dashboard', compact('pengaduans'));
})->name('admin.dashboard');

Route::get('/siswa/dashboard', function () {
    if (session('user_type') !== 'siswa' || !session()->has('siswa_id')) {
        return redirect()->route('login');
    }
    // provide siswa-specific stats (match status values used in app)
    $siswaId = session('siswa_id');
    $siswa = \App\Models\Siswa::find($siswaId);
    $kelas = $siswa->kelas ?? session('siswa_kelas') ?? '-';

    $total = \App\Models\Pengaduan::where('siswa_id', $siswaId)->count();
    // statuses in the app use 'Menunggu', 'Proses', 'Selesai' (capitalized)
    $selesai = \App\Models\Pengaduan::where('siswa_id', $siswaId)->where('status', 'Selesai')->count();
    // count pending as those not finished
    $baru = \App\Models\Pengaduan::where('siswa_id', $siswaId)->where('status', '!=', 'Selesai')->count();

    return view('siswa.dashboard', compact('total','selesai','baru','kelas'));
})->name('siswa.dashboard');

Route::resource('home', homecontroller::class);
Route::resource('siswa', SiswaController::class);
Route::resource('kategori', KategoriController::class);
Route::resource('sarana', SaranaController::class);
Route::resource('pengaduan', PengaduanController::class)->only(['index','create','store','show','edit','update','destroy']);

// Admin: update pengaduan status
Route::patch('pengaduan/{pengaduan}/status', [PengaduanController::class, 'updateStatus'])->name('pengaduan.updateStatus');

// If someone hits /logout via GET (bookmark/link), redirect to login
Route::get('/logout', function () {
    return redirect()->route('login');
});

// Direct GET logout (fallback) - performs logout and redirects to login
Route::get('/perform-logout', [AuthController::class, 'logout'])->name('perform.logout');

// Logout POST handler (modal in layout triggers this)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Login routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login/admin', [AuthController::class, 'loginAdmin'])->name('login.admin');
Route::post('/login/siswa', [AuthController::class, 'loginSiswa'])->name('login.siswa');

// (dashboard routes defined above)