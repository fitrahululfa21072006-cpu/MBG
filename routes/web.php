
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

use App\Models\Dokumentasi;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SekolahController;
use App\Http\Controllers\PenerimaController;
use App\Http\Controllers\MenuMakananController;
use App\Http\Controllers\JadwalDistribusiController;
use App\Http\Controllers\PenyaluranController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\SystemManagementController;
use App\Http\Controllers\DokumentasiController;


// ==========================================
// AUTENTIKASI LOGIN DAN LOGOUT
// ==========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ==========================================
// DASHBOARD UTAMA
// ==========================================

Route::get('/', function () {

    // Total data sekolah
    $totalSekolah = DB::table('sekolahs')->count();

    // Total penerima MBG
    $totalPenerima = DB::table('penerimas')->count();

    // Total menu makanan
    $totalMenu = DB::table('menu_makanans')->count();

    // Total penyaluran
    $totalPenyaluran = DB::table('penyalurans')->count();

    // Total porsi yang disalurkan
    $totalPorsi = DB::table('penyalurans')
        ->sum('jumlah_disalurkan');

    // Total penyaluran selesai
    $penyaluranSelesai = DB::table('penyalurans')
        ->where('status', 'Selesai')
        ->count();

    // Ambil 8 dokumentasi terbaru untuk galeri Dashboard
    $dokumentasis = Dokumentasi::latest()
        ->take(8)
        ->get();

    return view('dashboard', compact(
        'totalSekolah',
        'totalPenerima',
        'totalMenu',
        'totalPenyaluran',
        'totalPorsi',
        'penyaluranSelesai',
        'dokumentasis'
    ));

})->name('dashboard');


// ==========================================
// MANAJEMEN DATA SEKOLAH
// ==========================================

Route::resource('sekolah', SekolahController::class);


// ==========================================
// MANAJEMEN DATA PENERIMA MBG
// ==========================================

Route::resource('penerima', PenerimaController::class);


// ==========================================
// MANAJEMEN MENU MAKANAN
// ==========================================

Route::resource('menu-makanan', MenuMakananController::class);


// ==========================================
// MANAJEMEN JADWAL DISTRIBUSI
// ==========================================

Route::resource('jadwal-distribusi', JadwalDistribusiController::class);


// ==========================================
// MANAJEMEN PENYALURAN MBG
// ==========================================

Route::resource('penyaluran', PenyaluranController::class);


// ==========================================
// LAPORAN PENYALURAN MBG
// ==========================================

Route::get('/laporan', [LaporanController::class, 'index'])
    ->name('laporan.index');


// ==========================================
// SYSTEM MANAGEMENT - PUSAT MANAJEMEN MBG
// ==========================================

Route::get('/system-management', [SystemManagementController::class, 'index'])
    ->name('system-management.index');


// ==========================================
// GALERI DOKUMENTASI MBG
// ==========================================

Route::get('/dokumentasi', [DokumentasiController::class, 'index'])
    ->name('dokumentasi.index');

Route::middleware('auth')->group(function () {

    // Tambah dokumentasi
    Route::post('/dokumentasi', [DokumentasiController::class, 'store'])
        ->name('dokumentasi.store');

    // Edit dokumentasi
    Route::put('/dokumentasi/{dokumentasi}', [DokumentasiController::class, 'update'])
        ->name('dokumentasi.update');

    // Hapus dokumentasi
    Route::delete('/dokumentasi/{dokumentasi}', [DokumentasiController::class, 'destroy'])
        ->name('dokumentasi.destroy');

});
