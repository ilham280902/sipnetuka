<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Controllers Auth
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\Auth\ForgotPasswordController;

// Dashboard Controller
use App\Http\Controllers\Dashboard\AdminDashboardController;
use App\Http\Controllers\Dashboard\GuruDashboardController;
use App\Http\Controllers\Dashboard\WaliKelasDashboardController;
use App\Http\Controllers\Dashboard\KepsekDashboardController;

// CRUD Controllers
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\MapelController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\TahunAjaranController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Guru\CPMapelController;
use App\Http\Controllers\Guru\NilaiHarianController;
use App\Http\Controllers\Guru\NilaiController;
use App\Http\Controllers\WaliKelas\RekapNilaiController;
use App\Http\Controllers\Kepsek\LaporanNilaiController;
use App\Http\Controllers\Kepsek\LaporanKelasController;

/*
|--------------------------------------------------------------------------
| ROOT → LOGIN
|--------------------------------------------------------------------------
*/
Route::get('/', fn() => redirect()->route('login'));

/*
|--------------------------------------------------------------------------
| GUEST
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {

    // LOGIN
    Route::get('/login', [AuthController::class, 'loginPage'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');

    // LUPA PASSWORD
    Route::get('/forgot-password', [ForgotPasswordController::class, 'requestForm'])
        ->name('password.request');

    Route::post('/forgot-password', [ForgotPasswordController::class, 'checkUser'])
        ->name('password.check');

    Route::get('/reset-password/{user}', [ForgotPasswordController::class, 'resetForm'])
        ->name('password.resetForm');

    Route::post('/reset-password/{user}', [ForgotPasswordController::class, 'resetPassword'])
        ->name('password.update');
});


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->middleware('role:admin')->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('admin.dashboard');

        Route::resource('guru', GuruController::class)->except(['show']);
        Route::resource('kelas', KelasController::class)->except(['show']);
        Route::resource('mapel', MapelController::class)->except(['show']);
        Route::resource('siswa', SiswaController::class)->except(['show']);
        Route::get('/siswa/export/{kelas}', [SiswaController::class, 'export'])
            ->name('siswa.export');

        Route::resource('tahunajaran', TahunAjaranController::class)->except(['show']);
        Route::resource('jadwal', JadwalController::class)->except(['show']);

        Route::get('/jadwal/export/pdf', [JadwalController::class, 'exportPDF'])
            ->name('jadwal.export.pdf');

        Route::resource('user', UserController::class)->except(['show']);
    });

    /*
    |--------------------------------------------------------------------------
    | GURU & WALI KELAS (akses kode guru sama)
    |--------------------------------------------------------------------------
    */
    Route::prefix('guru')->middleware('role:guru,walikelas')->group(function () {

        Route::get('/dashboard', [GuruDashboardController::class, 'index'])
            ->name('guru.dashboard');

        Route::resource('cp', CPMapelController::class)->except(['show'])->names('guru.cp');
        Route::resource('nilai-harian', NilaiHarianController::class)->names('nilai-harian');
        Route::resource('nilai', NilaiController::class)->except(['show'])->names('guru.nilai');
    });

    /*
    |--------------------------------------------------------------------------
    | WALI KELAS KHUSUS
    |--------------------------------------------------------------------------
    */
    Route::prefix('walikelas')->middleware('role:walikelas')->group(function () {

        Route::get('/dashboard', [WaliKelasDashboardController::class, 'index'])
            ->name('walikelas.dashboard');
        Route::resource('cp', CPMapelController::class)->except(['show'])->names('walikelas.cp');

        // WALI KELAS JUGA AKSES NILAI HARIAN YG SAMA
        Route::resource('nilai-harian', NilaiHarianController::class)
            ->names('nilai_harian');


        Route::resource('nilai', NilaiController::class)
            ->except(['show'])
            ->names('walikelas.nilai');

        Route::get('/rekap/nilai', [RekapNilaiController::class, 'index'])
            ->name('walikelas.rekap.nilai');
        Route::get('/wali-kelas/rekap/export-pdf', [RekapNilaiController::class, 'exportPdf'])->name('walikelas.rekap.exportpdf');
    });

    /*
    |--------------------------------------------------------------------------
    | KEPALA SEKOLAH
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:kepalasekolah')
        ->prefix('kepsek')
        ->name('kepsek.')
        ->group(function () {

            Route::get('/dashboard', [KepsekDashboardController::class, 'index'])
                ->name('dashboard');

            // routes/web.php
            Route::prefix('laporan')->name('laporan.')->group(function () {

                Route::get('/nilai', [\App\Http\Controllers\Kepsek\LaporanNilaiController::class, 'index'])
                    ->name('nilai');

                Route::get('/nilai/{kelas_id}/{mapel_id}', [\App\Http\Controllers\Kepsek\LaporanNilaiController::class, 'show'])
                    ->name('nilai.show');

                Route::get('/nilai/export/pdf/{kelas_id}/{mapel_id}', [LaporanNilaiController::class, 'exportPDF'])
                    ->name('nilai.exportPdf');
            });

            Route::prefix('laporan/kelas')->name('laporan.kelas.')->group(function () {
                Route::get('/', [LaporanKelasController::class, 'index'])->name('index');
                Route::get('/{id}', [LaporanKelasController::class, 'show'])->name('show');
                Route::get('/{id}/export-pdf', [LaporanKelasController::class, 'exportPdf'])->name('exportPdf');
            });
        });


    /*
    |--------------------------------------------------------------------------
    | PROFIL
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile.index')
        ->middleware('auth');

    Route::get('/profile/password', [ProfileController::class, 'editPassword'])
        ->name('profile.password')
        ->middleware('auth');

    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.update.password')
        ->middleware('auth');

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */
    Route::post('/logout', function () {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');
});
