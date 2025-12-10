<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\IsAdmin;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'admin' ? redirect()->route('dashboard.admin') : redirect()->route('anggota.index');
    }
    return redirect()->route('login');
});

// ===============================
// 🔐 LOGIN & LOGOUT
// ===============================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ===============================
// 👑 ADMIN AREA
// ===============================
Route::middleware(['auth', IsAdmin::class])->group(function () {

    // 🧭 Dashboard Admin
    Route::get('/admin', [DashboardController::class, 'index'])->name('dashboard.admin');

    // 📚 CRUD Buku
    Route::resource('books', BookController::class);

    // 👥 CRUD Anggota
    Route::resource('anggotas', AnggotaController::class)->except(['show']);

    // 📄 CRUD Peminjaman (oleh admin)
    Route::resource('peminjaman', PeminjamanController::class)->except(['create', 'show']);
});

// ===============================
// 👤 ANGGOTA AREA
// ===============================
Route::middleware('auth')->group(function () {

    // 🧭 Dashboard Anggota
    Route::get('/anggota', function () {
        if (auth()->user()->role !== 'anggota') {
            return redirect()->route('dashboard.admin');
        }
        return view('user.DashboardAnggota');
    })->name('anggota.index');

    // 📄 Lihat daftar peminjaman (optional: buat anggota)
    // Route::get('/anggota/peminjaman', [PeminjamanController::class, 'indexAnggota'])->name('anggota.peminjaman');
    Route::get('/anggota/buku', function () {
        $books = \App\Models\Buku::all();
        return view('user.books.index', compact('books'));
    })->name('anggota.buku');

    // 📄 Proses user meminjam buku
    Route::post('/anggota/peminjaman', [PeminjamanController::class, 'storeUser'])->name('anggota.peminjaman.store');
    Route::get('/anggota/profil', [AnggotaController::class, 'profil'])->name('anggota.profil')->middleware('auth');

    
    // ⭐ Fitur favorit, dll bisa ditambahkan di sini
});
