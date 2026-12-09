<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WahanaController;
use App\Http\Controllers\AdminAuthController;
use App\Models\wahana;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WahanaQueryBuilderController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WahanaImageController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/informasi', function () {
    $wahanas = wahana::all();

    return view('wahana.informasi', compact('wahanas'));
})->name('wahana.informasi');

// Detail wahana untuk Guest
Route::get('/informasi/{id}', function ($id) {
    $wahana = wahana::with('images')->findOrFail($id);

    return view('wahana.guest-show', compact('wahana'));
})->name('wahana.guest.show');

// Halaman login admin
Route::get('/admin/login', function () {
    return view('admin.login');
})->name('admin.login');

// Proses login admin
Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.process');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('dashboard');

// Dashboard khusus Customer
Route::get('/customer/dashboard', function () {
    return view('customer.dashboard');
})
    ->middleware(['auth', 'role:customer'])
    ->name('customer.dashboard');

// Proses logout admin
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('admin.logout');

// Fitur Profil Pengguna (Admin dan Customer)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::post('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Pengelolaan Wahana khusus Admin
Route::resource('wahana', WahanaController::class)
    ->middleware(['auth', 'role:admin']);

// Upload dan hapus foto wahana khusus Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::post('/wahana/{wahanaId}/images', [WahanaImageController::class, 'store'])
        ->name('wahana.images.store');

    Route::delete('/wahana/{wahanaId}/images/{imageId}', [WahanaImageController::class, 'destroy'])
        ->name('wahana.images.destroy');
});

// Pengelolaan Wahana Query Builder khusus Admin
Route::prefix('wahana-query-builder')
    ->middleware(['auth', 'role:admin'])
    ->name('wahana.query-builder.')
    ->group(function () {
        Route::get('/', [WahanaQueryBuilderController::class, 'index'])->name('index');
        Route::get('/create', [WahanaQueryBuilderController::class, 'create'])->name('create');
        Route::post('/', [WahanaQueryBuilderController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [WahanaQueryBuilderController::class, 'edit'])->name('edit');
        Route::put('/{id}', [WahanaQueryBuilderController::class, 'update'])->name('update');
        Route::delete('/{id}', [WahanaQueryBuilderController::class, 'destroy'])->name('destroy');
    });

// Halaman registrasi Customer
Route::get('/register', [RegisterController::class, 'index'])
    ->name('register');

// Proses registrasi Customer
Route::post('/register', [RegisterController::class, 'register'])
    ->name('register.process');

// Forgot Password
Route::get('/forgot-password', [ForgotPasswordController::class, 'index'])
    ->middleware('guest')
    ->name('password.request');

Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])
    ->middleware('guest')
    ->name('password.email');

// Reset Password
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'index'])
    ->middleware('guest')
    ->name('password.reset');

Route::post('/reset-password', [ResetPasswordController::class, 'reset'])
    ->middleware('guest')
    ->name('password.update');

// Mengarahkan halaman login bawaan Laravel ke login admin
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

// Login With Google
Route::get('/auth/google', [GoogleAuthController::class, 'redirectToGoogle'])
    ->name('google.login');

Route::get('/auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback'])
    ->name('google.callback');
