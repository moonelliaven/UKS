
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SiswaPortalController;


// logout

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('role:admin,siswa')
    ->name('logout');

// login

Route::middleware('guest')->group(function () {

    Route::get('/', [LoginController::class, 'index'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'authenticate'])
        ->name('login.authenticate');

});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('role:admin,siswa')
    ->name('logout');

// admin

Route::prefix('admin')
    ->name('admin.')
    ->middleware('role:admin')
    ->group(function () {

        Route::get('/', function () {
            return view('admin.dashboard');
        })->name('dashboard');


        // SISWA
        Route::prefix('siswa')->name('siswa.')->group(function () {

            Route::get('/', [SiswaController::class, 'index'])->name('index');
            Route::get('/create', [SiswaController::class, 'create'])->name('create');
            Route::post('/', [SiswaController::class, 'store'])->name('store');
            Route::get('/{siswa}/edit', [SiswaController::class, 'edit'])->name('edit');
            Route::put('/{siswa}', [SiswaController::class, 'update'])->name('update');
            Route::delete('/{siswa}', [SiswaController::class, 'destroy'])->name('destroy');

        });


        // OBAT
        Route::prefix('obat')->name('obat.')->group(function () {

            Route::get('/', [ObatController::class, 'index'])->name('index');
            Route::get('/create', [ObatController::class, 'create'])->name('create');
            Route::post('/', [ObatController::class, 'store'])->name('store');
            Route::get('/{obat}/edit', [ObatController::class, 'edit'])->name('edit');
            Route::put('/{obat}', [ObatController::class, 'update'])->name('update');
            Route::delete('/{obat}', [ObatController::class, 'destroy'])->name('destroy');

        });


        // KUNJUNGAN
        Route::prefix('kunjungan')->name('kunjungan.')->group(function () {

            Route::get('/', [KunjunganController::class, 'index'])->name('index');
            Route::get('/create', [KunjunganController::class, 'create'])->name('create');
            Route::post('/', [KunjunganController::class, 'store'])->name('store');
            Route::get('/{kunjungan}/edit', [KunjunganController::class, 'edit'])->name('edit');
            Route::put('/{kunjungan}', [KunjunganController::class, 'update'])->name('update');
            Route::delete('/{kunjungan}', [KunjunganController::class, 'destroy'])->name('destroy');

        });


        // EXPORT PDF & EXCEL
        Route::get('/export/siswa', [PDFController::class, 'siswa'])
            ->name('export.siswa');
        Route::get('/export/obat', [PDFController::class, 'obat'])
            ->name('export.obat');
        Route::get('/export/kunjungan', [PDFController::class, 'kunjungan'])
            ->name('export.kunjungan');
        Route::get('/export/kunjungan/excel', [PDFController::class, 'kunjunganExcel'])
            ->name('export.kunjungan.excel');

    });

// siswa

Route::prefix('siswa') ->name('siswa.') ->middleware('role:siswa') ->group(function () {
    Route::get('/dashboard', [SiswaPortalController::class, 'dashboard'])
        ->name('dashboard');
    });
