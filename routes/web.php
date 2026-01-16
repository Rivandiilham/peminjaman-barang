<?php
// routes/web.php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BarangController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Route untuk home (handle redirect default Laravel)
Route::get('/home', [AuthController::class, 'home'])->name('home');
Route::get('/dashboard', [AuthController::class, 'home'])->name('dashboard');

// Halaman utama redirect ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Public routes (hanya untuk guest/tamu)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout (harus login dulu)
Route::middleware('auth')->post('/logout', [AuthController::class, 'logout'])->name('logout');

// User routes (harus login dan role user)
Route::middleware('auth')->group(function () {
    // Dashboard user
    Route::get('/user/dashboard', function () {
        if (Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return view('user.dashboard');
    })->name('user.dashboard');
    
    // Barang - daftar barang yang bisa dipinjam
    Route::get('/user/barang', [BarangController::class, 'index'])->name('user.barang');
    
    // Peminjaman - pinjam barang
    Route::get('/user/barang/{barang}/pinjam', [BarangController::class, 'showPinjamForm'])->name('user.barang.pinjam.form');
    Route::post('/user/barang/{barang}/pinjam', [BarangController::class, 'pinjam'])->name('user.pinjam');
    
    // Riwayat peminjaman
    Route::get('/user/riwayat', [BarangController::class, 'riwayatPeminjaman'])->name('user.riwayat');
    
    // Kembalikan barang 
    Route::post('/user/peminjaman/{peminjaman}/kembalikan', [BarangController::class, 'kembalikanBarang'])->name('user.peminjaman.kembalikan');
});

// Admin routes (harus login dan role admin)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Barang routes
    Route::get('/barang', [AdminController::class, 'barangIndex'])->name('barang.index');
    Route::get('/barang/create', [AdminController::class, 'barangCreate'])->name('barang.create');
    Route::post('/barang', [AdminController::class, 'barangStore'])->name('barang.store');
    Route::get('/barang/{barang}', [AdminController::class, 'barangShow'])->name('barang.show');
    Route::get('/barang/{barang}/edit', [AdminController::class, 'barangEdit'])->name('barang.edit');
    Route::put('/barang/{barang}', [AdminController::class, 'barangUpdate'])->name('barang.update');
    Route::delete('/barang/{barang}', [AdminController::class, 'barangDestroy'])->name('barang.destroy');
    
    // Peminjaman routes
    Route::get('/peminjaman', [AdminController::class, 'peminjamanIndex'])->name('peminjaman.index');
    Route::get('/peminjaman/{peminjaman}', [AdminController::class, 'peminjamanShow'])->name('peminjaman.show');
    Route::get('/peminjaman/{peminjaman}/edit', [AdminController::class, 'showUpdateStatus'])->name('peminjaman.edit');
    Route::put('/peminjaman/{peminjaman}', [AdminController::class, 'updatePeminjamanStatus'])->name('peminjaman.update');
    Route::delete('/peminjaman/{peminjaman}', [AdminController::class, 'destroyPeminjaman'])->name('peminjaman.destroy');
    
    // Quick action routes
    Route::post('/peminjaman/{peminjaman}/setujui', [AdminController::class, 'setujuiPeminjaman'])->name('peminjaman.setujui');
    Route::post('/peminjaman/{peminjaman}/tolak', [AdminController::class, 'tolakPeminjaman'])->name('peminjaman.tolak');
    Route::post('/peminjaman/{peminjaman}/kembalikan', [AdminController::class, 'kembalikanPeminjaman'])->name('peminjaman.kembalikan');
    
    // Laporan routes
    Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan.index');
    Route::get('/laporan/export', [AdminController::class, 'exportLaporan'])->name('laporan.export');
    
    // User Management
    Route::get('/users', [AdminController::class, 'userIndex'])->name('user.index');
    Route::get('/users/{user}/edit', [AdminController::class, 'userEdit'])->name('user.edit');
    Route::put('/users/{user}', [AdminController::class, 'userUpdate'])->name('user.update');
    Route::delete('/users/{user}', [AdminController::class, 'userDestroy'])->name('user.destroy');
});

// Fallback route untuk testing (opsional)
Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');

// Fallback untuk 404
Route::fallback(function () {
    return view('errors.404');
});