<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes - Manajemen Kos Cilado
|--------------------------------------------------------------------------
*/

// --- 1. LANDING PAGE ---
Route::get('/', function () {
    return view('welcome_pilihan');
})->name('pilihan.login');


// --- 2. AUTHENTICATION ADMIN ---
Route::prefix('admin')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginAdmin'])->name('login.admin');
    Route::post('/login', [AuthController::class, 'loginAdmin'])->name('login.admin.post');
});


// --- 3. AUTHENTICATION PENGHUNI ---
Route::prefix('pesan-kos-auth')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginPenghuni'])->name('login.penghuni');
    Route::post('/login', [AuthController::class, 'loginPenghuni'])->name('login.penghuni.post');
    
    // Rute Registrasi Penghuni
    Route::get('/register', [AuthController::class, 'showRegisterPenghuni'])->name('register.penghuni');
    Route::post('/register', [AuthController::class, 'registerPenghuni'])->name('register.penghuni.post');
});


// --- 4. LOGOUT ---
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// --- 5. FITUR TERPROTEKSI (MIDDLEWARE AUTH) ---
Route::middleware(['auth'])->group(function () {

    // 1. Dashboard Utama
    Route::get('/dashboard', [BukuController::class, 'index'])->name('buku.index');
    
    // 2. RIWAYAT PESANAN (Prioritas Tinggi)
    Route::get('/riwayat-pesanan', [BukuController::class, 'riwayat'])->name('buku.riwayat');

    // 3. Jalur khusus Form Pesan Kos
    Route::get('/pesan-kos', [BukuController::class, 'index'])->name('buku.pesan');
    
    // 4. Operasi Data Penghuni (CRUD)
    Route::post('/tambah-penghuni', [BukuController::class, 'tambah'])->name('buku.tambah');
    Route::get('/edit-penghuni/{id}', [BukuController::class, 'edit'])->name('buku.edit');
    Route::post('/update-penghuni/{id}', [BukuController::class, 'update'])->name('buku.update');
    Route::get('/hapus-penghuni/{id}', [BukuController::class, 'hapus'])->name('buku.hapus');

    // 5. Fitur Laporan & Export (Excel & PDF)
    Route::get('/laporan', [BukuController::class, 'laporan'])->name('buku.laporan');
    Route::get('/export-excel', [BukuController::class, 'exportExcel'])->name('laporan.excel');
    
    // CETAK PDF SEMUA DATA (LAPORAN)
    Route::get('/cetak-pdf', [BukuController::class, 'cetak_pdf'])->name('cetak.pdf');
    
    // CETAK PDF PER ID (STRUK/NOTA) - Pastikan ini ada!
    Route::get('/cetak-struk/{id}', [BukuController::class, 'cetak_struk'])->name('cetak.struk');

    // 6. Fitur Profile
    Route::get('/profile', [BukuController::class, 'profile'])->name('buku.profile');
    Route::get('/profile/edit', [BukuController::class, 'editProfile'])->name('buku.profile.edit'); 
    Route::post('/profile/update', [BukuController::class, 'updateProfile'])->name('buku.profile.update'); 

    // 7. Fitur Setting
    Route::get('/setting', [BukuController::class, 'setting'])->name('buku.setting');
    Route::post('/setting/update', [BukuController::class, 'updateSetting'])->name('buku.setting.update');
});