<?php

use Illuminate\Support\Facades\Route;

// ===== Import Controller Admin =====
use App\Http\Controllers\Admin\Auth\LoginController as AdminLoginController;
use App\Http\Controllers\Admin\Auth\RegisterController as AdminRegisterController;
use App\Http\Controllers\Admin\LogbookController as AdminLogbookController;
use App\Http\Controllers\Admin\PendataanController;
use App\Http\Controllers\Admin\LogbookController;

// ===== Import Controller User =====
use App\Http\Controllers\User\LoginController as UserLoginController;
use App\Http\Controllers\User\RegisterController as UserRegisterController;
use App\Http\Controllers\User\FileController as UserFileController;
use App\Http\Controllers\User\LogbookController as UserLogbookController;
/*
|--------------------------------------------------------------------------
| USER ROUTES
|--------------------------------------------------------------------------
*/

// Login User
Route::get('/login', [UserLoginController::class, 'showLoginForm'])->name('user.login.form');
Route::post('/login', [UserLoginController::class, 'login'])->name('user.login');
Route::post('/logout', [UserLoginController::class, 'logout'])->name('user.logout');

// Register User
Route::get('/register', [UserRegisterController::class, 'showRegistrationForm'])->name('user.register.form');
Route::post('/register', [UserRegisterController::class, 'register'])->name('user.register');

// Dashboard User
Route::get('/dashboard', function () {
    return view('user.dashboard');
})->name('user.dashboard');



// === Upload Berkas User ===
Route::prefix('user')->middleware(['auth'])->group(function () {
    Route::get('/berkas', [UserFileController::class, 'index'])->name('user.berkas.index');
    Route::post('/berkas', [UserFileController::class, 'store'])->name('user.berkas.store');
    // === Logbook User (Per Hari) ===
Route::prefix('user')->middleware(['auth'])->group(function () {
    Route::get('/logbook', [UserLogbookController::class, 'index'])
        ->name('user.logbook.index');

    Route::post('/logbook', [UserLogbookController::class, 'store'])
        ->name('user.logbook.store');

     Route::middleware(['auth'])->prefix('user')->name('user.')->group(function () {
    Route::get('/logbook/download', [UserLogbookController::class, 'download'])
        ->name('logbook.download');
});
});

});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {

    // Login & Register Admin
    Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminLoginController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');

    Route::get('/register', [AdminRegisterController::class, 'showRegistrationForm'])->name('admin.register');
    Route::post('/register', [AdminRegisterController::class, 'register'])->name('admin.register.submit');

    /*
    |--------------------------------------------------------------------------
    | ADMIN PROTECTED ROUTES (hanya bisa diakses jika login admin)
    |--------------------------------------------------------------------------
    */
    Route::middleware(['auth:admin'])->group(function () {

        // === Pendataan Magang ===
        Route::get('/pendataan', [PendataanController::class, 'index'])->name('admin.pendataan.index');
        Route::post('/pendataan', [PendataanController::class, 'store'])->name('admin.pendataan.store');
        Route::get('/pendataan/data', [PendataanController::class, 'getData'])->name('admin.pendataan.data');
        Route::get('/pendataan/{id}', [PendataanController::class, 'show']);
         Route::put('/pendataan/{id}', [PendataanController::class, 'update'])
        ->name('admin.pendataan.update');
        Route::delete('/pendataan/{id}', [PendataanController::class, 'destroy'])
        ->name('admin.pendataan.destroy');

        // === Kelola Berkas User ===
        Route::get('berkas', [\App\Http\Controllers\Admin\BerkasController::class, 'index'])->name('admin.berkas.index');
         Route::post('berkas/{file}', [\App\Http\Controllers\Admin\BerkasController::class, 'updateStatus'])->name('admin.berkas.update');

      
       // === Logbook Admin ===
    Route::get('/logbook', [AdminLogbookController::class, 'index'])
    ->name('admin.logbook.index');
     Route::post('/logbook/{id}',
        [App\Http\Controllers\Admin\LogbookController::class, 'updateStatus']
    )->name('admin.logbook.update');
    
   });

   
});
