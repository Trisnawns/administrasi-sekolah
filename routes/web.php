<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MuridController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\JadwalPelajaranController;
use App\Http\Controllers\AbsensiGuruController;
use App\Http\Controllers\AbsensiMuridController;
use App\Http\Controllers\IzinMuridController;
use App\Http\Controllers\IzinGuruController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PengaturanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman utama → redirect ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Route /dashboard Utama (Auto-redirect sesuai Role setelah Login)
Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->hasRole('super_admin')) {
        return redirect()->route('dashboard.admin');
    } elseif ($user->hasRole('guru')) {
        return redirect()->route('dashboard.guru');
    } elseif ($user->hasRole('murid')) {
        return redirect()->route('dashboard.murid');
    }
    return redirect()->route('login');
})->middleware('auth')->name('dashboard');

// Route Khusus Super Admin
Route::middleware(['auth', 'role:super_admin'])->group(function () {
    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])->name('dashboard.admin');

    Route::resource('guru', GuruController::class);
    Route::post('/guru/{guru}/assign-mapel', [GuruController::class, 'assignMapel'])->name('guru.assign-mapel');
    Route::delete('/guru/{guru}/remove-mapel/{mapel}/{kelas}', [GuruController::class, 'removeMapel'])->name('guru.remove-mapel');

    Route::resource('kelas', KelasController::class)->parameters(['kelas' => 'kelas']);
    Route::post('/kelas/{kelas}/assign-mapel', [KelasController::class, 'assignMapel'])->name('kelas.assign-mapel');
    Route::delete('/kelas/{kelas}/remove-mapel/{mapel}', [KelasController::class, 'removeMapel'])->name('kelas.remove-mapel');

    Route::resource('murid', MuridController::class);
    Route::resource('mata-pelajaran', MataPelajaranController::class);
    Route::resource('jadwal-pelajaran', JadwalPelajaranController::class)->parameters(['jadwal-pelajaran' => 'jadwalPelajaran']);

    Route::get('/absensi-guru', [AbsensiGuruController::class, 'indexAdmin'])->name('absensi-guru.admin');
    Route::post('/absensi-guru', [AbsensiGuruController::class, 'storeAdmin'])->name('absensi-guru.store-admin');

    // Admin Kelola Izin Guru & Laporan
    Route::get('/izin-guru/kelola', [IzinGuruController::class, 'kelola'])->name('izin-guru.kelola');
    Route::post('/izin-guru/{id}/proses', [IzinGuruController::class, 'proses'])->name('izin-guru.proses');
    Route::get('/laporan/absensi-guru', [LaporanController::class, 'absensiGuru'])->name('laporan.absensi-guru');
    Route::get('/laporan/absensi-guru/cetak', [LaporanController::class, 'cetakAbsensiGuru'])->name('laporan.absensi-guru.cetak');

    // Pengaturan Sistem Super Admin
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::post('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
});

// Route Khusus Guru & Super Admin
Route::middleware(['auth', 'role:guru|super_admin'])->group(function () {
    Route::get('/dashboard/guru', [DashboardController::class, 'guru'])->name('dashboard.guru');
    Route::post('/absensi-guru/checkin', [AbsensiGuruController::class, 'checkinGuru'])->name('absensi-guru.checkin');

    Route::get('/absensi/hari-ini', [AbsensiMuridController::class, 'hariIni'])->name('absensi-murid.hari-ini');
    Route::get('/absensi/input/{jadwal}', [AbsensiMuridController::class, 'inputJadwal'])->name('absensi-murid.input-jadwal');
    Route::post('/absensi/store-jadwal/{jadwal}', [AbsensiMuridController::class, 'storeJadwal'])->name('absensi-murid.store-jadwal');
    Route::get('/absensi-murid', [AbsensiMuridController::class, 'index'])->name('absensi-murid.index');
    Route::post('/absensi-murid', [AbsensiMuridController::class, 'store'])->name('absensi-murid.store');

    // Kotak Masuk Izin Murid & Review untuk Guru (/izin/inbox & /izin/{id}/review)
    Route::get('/izin/inbox', [IzinMuridController::class, 'kelola'])->name('izin-murid.kelola');
    Route::get('/izin/{id}/review', [IzinMuridController::class, 'review'])->name('izin-murid.review');
    Route::post('/izin/{id}/proses', [IzinMuridController::class, 'proses'])->name('izin-murid.proses');

    // Guru Ajukan Izin Cuti/Sakit
    Route::get('/izin-guru/create', [IzinGuruController::class, 'create'])->name('izin-guru.create');
    Route::post('/izin-guru', [IzinGuruController::class, 'store'])->name('izin-guru.store');
    Route::get('/izin-guru/history', [IzinGuruController::class, 'history'])->name('izin-guru.history');

    // Laporan Rekap Kelas (Murid) & Laporan Izin
    Route::get('/laporan/absensi-murid', [LaporanController::class, 'absensiMurid'])->name('laporan.absensi-murid');
    Route::get('/laporan/absensi-murid/cetak', [LaporanController::class, 'cetakAbsensiMurid'])->name('laporan.absensi-murid.cetak');
    Route::get('/laporan/izin', [LaporanController::class, 'izin'])->name('laporan.izin');
    Route::get('/laporan/izin/cetak', [LaporanController::class, 'cetakIzin'])->name('laporan.izin.cetak');
});

// Route Khusus Murid (/izin/ajukan & /izin/riwayat)
Route::middleware(['auth', 'role:murid'])->group(function () {
    Route::get('/dashboard/murid', [DashboardController::class, 'murid'])->name('dashboard.murid');
    Route::get('/izin/ajukan', [IzinMuridController::class, 'create'])->name('izin-murid.create');
    Route::post('/izin/ajukan', [IzinMuridController::class, 'store'])->name('izin-murid.store');
    Route::get('/izin/riwayat', [IzinMuridController::class, 'history'])->name('izin-murid.history');
});

// Route Umum Terautentikasi (Jadwal Saya, Notifikasi & Profil)
Route::middleware('auth')->group(function () {
    Route::get('/jadwal/saya', [JadwalPelajaranController::class, 'jadwalSaya'])->name('jadwal.saya');
    
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::get('/notifikasi/{id}/read', [NotifikasiController::class, 'markAsRead'])->name('notifikasi.read');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';