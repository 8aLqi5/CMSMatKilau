<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ErphController;
use App\Http\Controllers\RptController;
use App\Http\Controllers\PbdController;
use App\Http\Controllers\UasaController;
use App\Http\Controllers\DskpController;
use App\Http\Controllers\PentaksiranController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| 1. HALAMAN LOG MASUK & GUEST
|--------------------------------------------------------------------------
*/
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.view');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('forgot-password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::match(['post', 'put'], '/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::put('/profile/password', [AuthController::class, 'updatePassword'])
    ->middleware('auth')
    ->name('profile.password.update');

/*
|--------------------------------------------------------------------------
| 2. KAWASAN PENGGUNA LOG MASUK (AUTH)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // =========================================================================
    // ⭐️ 1. KUMPULAN PENOLONG KANAN (PK)
    // =========================================================================
    Route::prefix('pk')->name('pk.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'pk'])->name('dashboard');
        Route::get('/pbd', [PbdController::class, 'index'])->name('pbd');
        Route::get('/uasa', [UasaController::class, 'index'])->name('uasa');

        // Pengurusan DSKP oleh PK (Upload, Kemaskini, Padam)
        Route::get('/dskp', [DskpController::class, 'index'])->name('dskp');
        Route::get('/dskp/create', [DskpController::class, 'create'])->name('dskp.create');
        Route::post('/dskp', [DskpController::class, 'store'])->name('dskp.store');
        Route::get('/dskp/{id}/edit', [DskpController::class, 'edit'])->name('dskp.edit');
        Route::put('/dskp/{id}', [DskpController::class, 'update'])->name('dskp.update');
        Route::delete('/dskp/{id}', [DskpController::class, 'destroy'])->name('dskp.destroy');

        // Daftarkan route POST terus ke /dskp sekiranya borang anda menghantar ke /dskp
        Route::resource('dskp', DskpController::class);

        // Semakan RPT oleh PK
        Route::get('/rpt', [RptController::class, 'index'])->name('rpt');
        Route::patch('/rpt/{id}/status', [RptController::class, 'updateStatus'])->name('rpt.status.update');

        // Semakan eRPH oleh PK
        Route::get('/erph', [ErphController::class, 'index'])->name('erph');
        Route::patch('/erph/{id}/semak', [ErphController::class, 'updateStatus'])->name('erph.semak');
    });

    // =========================================================================
    // ⭐️ 2. KUMPULAN PANITIA (KETUA PANITIA)
    // =========================================================================
    Route::prefix('panitia')->name('panitia.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'panitia'])->name('dashboard');

        // CRUD RPT Panitia
        Route::get('/rpt', [RptController::class, 'index'])->name('rpt');
        Route::post('/rpt', [RptController::class, 'store'])->name('rpt.store');
        Route::put('/rpt/{id}', [RptController::class, 'update'])->name('rpt.update');
        Route::delete('/rpt/{id}', [RptController::class, 'destroy'])->name('rpt.destroy');
        Route::patch('/rpt/{id}/publish', [RptController::class, 'publishToTeachers'])->name('rpt.publish');

        // Modul Panitia Lain (DSKP Paparan Panitia)
        Route::get('/dskp', [DskpController::class, 'index'])->name('dskp');
        Route::get('/erph', [ErphController::class, 'index'])->name('erph');
        Route::get('/pbd', [PbdController::class, 'index'])->name('pbd');
        Route::get('/uasa', [UasaController::class, 'index'])->name('uasa');
        Route::get('/guru', [DashboardController::class, 'panitiaGuru'])->name('guru');
        Route::patch('/erph/{id}/semak', [ErphController::class, 'updateStatus'])->name('erph.semak');
    });

    // =========================================================================
    // ⭐️ 3. KUMPULAN GURU
    // =========================================================================
    Route::get('/dashboard/guru', [DashboardController::class, 'guru'])->name('guru.dashboard');
    Route::get('/guru/pbd', [PbdController::class, 'index'])->name('guru.pbd');
    Route::get('/guru/uasa', [UasaController::class, 'index'])->name('guru.uasa');
    Route::get('/guru/rpt', [RptController::class, 'index'])->name('guru.rpt');
    Route::get('/guru/dskp', [DskpController::class, 'index'])->name('guru.dskp');
    Route::get('/guru/erph', [ErphController::class, 'index'])->name('guru.erph');
    Route::resource('erph', ErphController::class);

    // =========================================================================
    // ⭐️ 4. MODUL UMUM & PENTAKSIRAN (PBD & UASA)
    // =========================================================================
    Route::resource('dskp', DskpController::class)->only(['index', 'show']);
    Route::resource('rpt', RptController::class)->only(['index', 'show']);
    Route::patch('/rpt/{id}/status', [RptController::class, 'updateStatus'])->name('rpt.status.update');

    Route::post('/uasa/import', [PbdController::class, 'importAssessments'])->name('uasa.import');
    Route::get('/uasa/import/template', [PbdController::class, 'downloadImportTemplate'])->name('uasa.import-template');
    Route::get('/uasa/guru', [UasaController::class, 'index'])->name('uasa.guru');
    Route::post('/pbd/import', [PbdController::class, 'importAssessments'])->name('pbd.import');
    Route::get('/pbd/import/template', [PbdController::class, 'downloadImportTemplate'])->name('pbd.import-template');
    Route::post('/pbd/batch-update', [PbdController::class, 'updateBatch'])->name('pbd.batch-update');
    Route::resource('pbd', PbdController::class);
    Route::resource('uasa', UasaController::class)->except(['show']);
    Route::get('/pentaksiran', [PentaksiranController::class, 'index'])->name('pentaksiran.index');
    Route::post('/pentaksiran/update', [PentaksiranController::class, 'updatePbdBatch'])->name('pentaksiran.update');
    Route::post('/pentaksiran/standard', [PentaksiranController::class, 'storeStandard'])->name('pentaksiran.standard.store');
    Route::post('/pentaksiran/markah', [PentaksiranController::class, 'saveStandardScores'])->name('pentaksiran.markah.save');
    Route::post('/pentaksiran/import', [PentaksiranController::class, 'importStandardScores'])->name('pentaksiran.import');
    Route::get('/pentaksiran/import/template', [PentaksiranController::class, 'downloadStandardTemplate'])->name('pentaksiran.import-template');
    Route::post('/murid/store', [PentaksiranController::class, 'storeStudent'])->name('murid.store');

    // Modul Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Modul ICT (Pengurusan Pengguna)
    Route::prefix('ict')->name('ict.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'ict'])->name('dashboard');
        Route::resource('users', UserController::class);
        Route::get('/jumlah-akaun-berdaftar', [DashboardController::class, 'ictRegisteredAccounts'])->name('jumlah-akaun-berdaftar');
        Route::get('/guru-mengajar', [DashboardController::class, 'ictTeachingStaff'])->name('guru-mengajar');
        Route::get('/jumlah-akaun-aktif', [DashboardController::class, 'ictActiveAccounts'])->name('jumlah-akaun-aktif');
        Route::get('/status-keselamatan-peranan', [DashboardController::class, 'ictRoleSecurity'])->name('status-keselamatan-peranan');
        Route::get('/pentadbir', fn() => view('ict.pentadbir'))->name('pentadbir');
        Route::get('/permintaan-reset-password', [UserController::class, 'passwordResetRequests'])->name('permintaan-reset-password');
        Route::post('/users/{user}/password-reset', [UserController::class, 'sendPasswordResetLink'])->name('users.password-reset');
    });
});