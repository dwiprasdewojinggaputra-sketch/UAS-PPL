<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Dilesin Academy Kursus Pemrograman & Bimbingan Belajar
|--------------------------------------------------------------------------
*/

// Public Company Profile & Catalog Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-kami', [AboutController::class, 'index'])->name('about');

// Program / Courses
Route::get('/program-kelas', [CourseController::class, 'index'])->name('courses.index');
Route::get('/program-kelas/{slug}', [CourseController::class, 'show'])->name('courses.show');
Route::post('/program-kelas/{slug}/daftar', [CourseController::class, 'enroll'])->name('courses.enroll');

// Informasi / Articles
Route::get('/informasi', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/informasi/{slug}', [ArticleController::class, 'show'])->name('articles.show');

// Contact
Route::get('/kontak', [ContactController::class, 'index'])->name('contact.index');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login']);
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});

Route::post('/keluar', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Role Dashboards (Siswa, Guru, Admin)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Admin CRUD Panel
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Kelola Siswa
        Route::resource('siswa', \App\Http\Controllers\Admin\SiswaController::class);

        // Kelola Guru & Tutor
        Route::resource('guru', \App\Http\Controllers\Admin\GuruController::class);

        // Kelola Program Kelas
        Route::resource('kelas', \App\Http\Controllers\Admin\KelasController::class);
    });
