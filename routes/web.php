<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\KeunggulanController; 
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\HeroSliderController;
use App\Http\Controllers\Admin\AlurController;
use App\Http\Controllers\Admin\JalurPendaftaranController;
use App\Http\Controllers\Admin\PpdbQuotaController;
use App\Http\Controllers\Admin\PpdbSyaratController;
use App\Http\Controllers\Admin\PendaftaranController as AdminPendaftaranController;
use App\Http\Controllers\Siswa\DokumenController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\PendaftaranController as SiswaPendaftaranController;
use App\Http\Controllers\Admin\NisController;
use App\Http\Controllers\Admin\PesertaDidikController;
use App\Http\Controllers\Admin\LaporanController;

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

Route::get('/daftar', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
Route::post('/daftar', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
Route::get('/pendaftar', [WelcomeController::class, 'pendaftar'])->name('pendaftar.publik');
Auth::routes();

// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('jurusan', JurusanController::class); 
    Route::resource('jadwal', JadwalController::class);
    Route::resource('slider', HeroSliderController::class); // <-- Tambahkan ini

    Route::resource('keunggulan', KeunggulanController::class);
    Route::get('/peserta-didik', [PesertaDidikController::class, 'index'])->name('peserta-didik.index');
    Route::get('/get-syarat-by-jalur/{jalur_id}', [PpdbSyaratController::class, 'getSyaratByJalur'])
        ->name('syarat-pendaftaran.get-by-jalur');

        Route::get('/generate-nis', [NisController::class, 'index'])->name('nis.index');
    Route::post('/generate-nis', [NisController::class, 'store'])->name('nis.store');

    Route::resource('syarat-pendaftaran', PpdbSyaratController::class);

    Route::resource('pendaftaran', AdminPendaftaranController::class);
    Route::patch('/pendaftaran/{pendaftaran}/update-status', [AdminPendaftaranController::class, 'updateStatus'])
        ->name('pendaftaran.updateStatus');

    Route::resource('faq', FaqController::class);

    Route::resource('alur', AlurController::class);

    Route::resource('ppdb-quota', PpdbQuotaController::class);

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

    Route::resource('jalur-pendaftaran', JalurPendaftaranController::class);
    Route::patch('jalur-pendaftaran/{jalurPendaftaran}/toggle-status', [JalurPendaftaranController::class, 'toggleStatus'])
        ->name('jalur-pendaftaran.toggleStatus');

     Route::get('pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::post('pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
});

Route::middleware(['auth', 'siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('dashboard');
   Route::get('/pendaftaran/edit', [SiswaPendaftaranController::class, 'edit'])->name('pendaftaran.edit');
    Route::put('/pendaftaran', [SiswaPendaftaranController::class, 'update'])->name('pendaftaran.update');
    Route::get('/pendaftaran/cetak-resi', [PendaftaranController::class, 'cetakResi'])->name('pendaftaran.cetakResi');
    Route::get('/dokumen', [DokumenController::class, 'index'])->name('dokumen.index');
    Route::post('/dokumen/upload', [DokumenController::class, 'store'])->name('dokumen.store');
    Route::delete('/dokumen/{dokumen}', [DokumenController::class, 'destroy'])->name('dokumen.destroy');
});