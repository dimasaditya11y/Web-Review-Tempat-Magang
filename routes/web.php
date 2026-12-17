<?php

use App\Http\Controllers\Admin\AdminCompanyController;
use App\Http\Controllers\Admin\AdminReviewController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

// Halaman Utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// Daftar Ulasan Magang & Direktori Perusahaan (Publik — bisa diakses tanpa login)
Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');

// Rute Guest (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Rute Terproteksi (Sudah Login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Hak akses Mahasiswa & Alumni: Kelola Ulasan & Ajukan Perusahaan Baru
    Route::middleware('role:mahasiswa,alumni')->group(function () {
        Route::get('/my-reviews', [ReviewController::class, 'myReviews'])->name('my-reviews');
        Route::resource('reviews', ReviewController::class)->except(['index', 'show']);

        Route::get('/companies/create', [CompanyController::class, 'create'])->name('companies.create');
        Route::post('/companies', [CompanyController::class, 'store'])->name('companies.store');
    });

    // Hak akses fitur khusus Admin
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::patch('/reviews/{review}/approve', [AdminReviewController::class, 'approve'])->name('reviews.approve');
        Route::patch('/reviews/{review}/reject', [AdminReviewController::class, 'reject'])->name('reviews.reject');
        Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');

        Route::resource('categories', AdminCategoryController::class)->except(['show']);
        Route::patch('/companies/{company}/verify', [AdminCompanyController::class, 'verify'])->name('companies.verify');
        Route::resource('companies', AdminCompanyController::class)->except(['show']);
    });
});

// Detail Profil Perusahaan (Publik — wajib diletakkan di bawah /companies/create)
Route::get('/companies/{company}', [CompanyController::class, 'show'])->name('companies.show');