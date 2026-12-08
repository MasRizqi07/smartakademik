<?php

use App\Http\Controllers\DashboardRedirectController;
use App\Livewire\Admin\EventUjianManager;
use App\Livewire\Admin\GuruManager;
use App\Livewire\Admin\ImportExcel;
use App\Livewire\Admin\KelasManager;
use App\Livewire\Admin\MapelManager;
use App\Livewire\Admin\PengaturanManager;
use App\Livewire\Admin\SiswaManager;
use App\Livewire\Admin\UserRoleManager;
use App\Livewire\Guru\AbsensiGuru;
use App\Livewire\Guru\NilaiGuru;
use App\Livewire\Guru\ProfilGuru;
use App\Livewire\Siswa\SiswaDashboard;
use App\Livewire\Waka\JadwalManager;
use App\Livewire\Waka\LaporanAkademik;
use App\Livewire\Waka\RekapAbsensi;
use App\Livewire\Waka\RekapNilai;
use Illuminate\Support\Facades\Route;

// Public & Information Routes
Route::view('/portal', 'portal')->name('portal');

if (config('features.public_marketing')) {
    Route::view('/', 'welcome')->name('home');
    Route::view('/tentang', 'tentang')->name('tentang');
    Route::view('/fitur', 'fitur')->name('fitur');
    Route::view('/prestasi', 'prestasi')->name('prestasi');
    Route::view('/kalender', 'kalender')->name('kalender');
    Route::view('/bantuan', 'bantuan')->name('bantuan');
    Route::view('/kontak', 'kontak')->name('kontak');
} else {
    Route::redirect('/', '/portal')->name('home');
}

// Authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {
    // Redirects to the dashboard matching the authenticated role.
    Route::get('dashboard', DashboardRedirectController::class)->name('dashboard');

    Route::view('profile', 'profile')->name('profile');

    // Admin TU routes
    Route::middleware('role:admin_tu')->prefix('admin')->name('admin.')->group(function () {
        Route::view('dashboard', 'admin.dashboard')->name('dashboard');
        Route::get('siswa', SiswaManager::class)->name('siswa');
        Route::get('guru', GuruManager::class)->name('guru');
        Route::get('kelas', KelasManager::class)->name('kelas');
        Route::get('mapel', MapelManager::class)->name('mapel');
        Route::get('jadwal', JadwalManager::class)->name('jadwal');
        Route::get('event-ujian', EventUjianManager::class)->name('event-ujian');
        Route::get('pengaturan', PengaturanManager::class)->name('pengaturan');
        Route::get('import', ImportExcel::class)->name('import');
        Route::get('users', UserRoleManager::class)->name('users');
        Route::get('laporan', LaporanAkademik::class)->name('laporan');
    });

    // Waka Kurikulum routes
    Route::middleware('role:waka_kurikulum')->prefix('waka')->name('waka.')->group(function () {
        Route::view('dashboard', 'waka.dashboard')->name('dashboard');
        Route::get('jadwal', JadwalManager::class)->name('jadwal');
        Route::get('event-ujian', EventUjianManager::class)->name('event-ujian');
        Route::get('rekap-absensi', RekapAbsensi::class)->name('rekap-absensi');
        Route::get('rekap-nilai', RekapNilai::class)->name('rekap-nilai');
        Route::get('laporan', LaporanAkademik::class)->name('laporan');
    });

    // Guru routes
    Route::middleware('role:guru')->prefix('guru')->name('guru.')->group(function () {
        Route::view('dashboard', 'guru.dashboard')->name('dashboard');
        Route::get('absensi', AbsensiGuru::class)->name('absensi');
        Route::get('nilai', NilaiGuru::class)->name('nilai');
        Route::get('profil', ProfilGuru::class)->name('profil');
        Route::get('jadwal', JadwalManager::class)->name('jadwal');
    });

    // Siswa routes
    Route::middleware('role:siswa')->prefix('siswa')->name('siswa.')->group(function () {
        Route::get('dashboard', SiswaDashboard::class)->name('dashboard');
    });
});

require __DIR__.'/auth.php';
