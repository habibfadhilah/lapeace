<?php
use App\Http\Controllers\{AlatController, AuthController, DashboardController, KategoriController, LabController, PeminjamanController, PerawatanController, ProfilController};
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/daftar', [AuthController::class, 'showDaftar'])->name('daftar');
    Route::post('/daftar', [AuthController::class, 'daftar']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Profil: ubah nama dan password sendiri (Admin dan User)
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/nama', [ProfilController::class, 'updateNama'])->name('profil.nama');

    // Semua peran boleh melihat daftar alat (Read)
    Route::get('alat', [AlatController::class, 'index'])->name('alat.index');

    // Peminjaman & Perawatan: hak akses per peran dan per status dicek di controller
    Route::resource('peminjaman', PeminjamanController::class)->except(['show'])->parameters(['peminjaman' => 'peminjaman']);
    Route::patch('peminjaman/{peminjaman}/batalkan', [PeminjamanController::class, 'batalkan'])->name('peminjaman.batalkan');
    Route::patch('peminjaman/{peminjaman}/perpanjangan', [PeminjamanController::class, 'ajukanPerpanjangan'])->name('peminjaman.perpanjangan');
    Route::resource('perawatan', PerawatanController::class)->except(['show'])->parameters(['perawatan' => 'perawatan']);

    // Hanya Admin
    Route::middleware(AdminOnly::class)->group(function () {
        Route::resource('alat', AlatController::class)->except(['index', 'show'])->parameters(['alat' => 'alat']);
        Route::resource('lab', LabController::class)->except(['show'])->parameters(['lab' => 'lab']);
        Route::resource('kategori', KategoriController::class)->except(['show'])->parameters(['kategori' => 'kategori']);
        Route::patch('peminjaman/{peminjaman}/setujui', [PeminjamanController::class, 'setujui'])->name('peminjaman.setujui');
        Route::patch('peminjaman/{peminjaman}/tolak', [PeminjamanController::class, 'tolak'])->name('peminjaman.tolak');
        Route::patch('peminjaman/{peminjaman}/kembalikan', [PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');
        Route::patch('peminjaman/{peminjaman}/perpanjangan/setujui', [PeminjamanController::class, 'setujuiPerpanjangan'])->name('peminjaman.perpanjangan.setujui');
        Route::patch('peminjaman/{peminjaman}/perpanjangan/tolak', [PeminjamanController::class, 'tolakPerpanjangan'])->name('peminjaman.perpanjangan.tolak');
        Route::delete('riwayat-peminjaman', [PeminjamanController::class, 'bersihkan'])->name('peminjaman.bersihkan');
    });
});
