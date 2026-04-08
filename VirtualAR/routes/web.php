<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TourController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\TutorialController;

// =======================
// HALAMAN UTAMA & TOUR
// =======================
Route::get('/', [TourController::class, 'index'])->name('home');
Route::get('/tour', [TourController::class, 'index'])->name('tour.index');

// =======================
// AUTH (REGISTER & LOGIN)
// =======================
Route::get('/register', [AdmissionController::class, 'showRegister'])->name('register');
Route::post('/register', [AdmissionController::class, 'register'])->name('register.store');

Route::get('/login', [AdmissionController::class, 'showLogin'])->name('login');
Route::post('/login', [AdmissionController::class, 'login'])->name('login.store');

// 🔥 FIX: logout pakai POST (lebih aman)
Route::post('/logout', [AdmissionController::class, 'logout'])->name('logout');

// =======================
// USER (STUDENT FLOW)
// =======================
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdmissionController::class, 'dashboard'])->name('dashboard');

    // Isi Data
    Route::get('/isi-data', [AdmissionController::class, 'showIsiData'])->name('isi_data');
    Route::post('/isi-data', [AdmissionController::class, 'storeIsiData'])->name('isi_data.store');

    // Pilih Kursus
    Route::get('/pilih-course', [AdmissionController::class, 'showPilihCourse'])->name('pilih_course');
    Route::post('/pilih-course', [AdmissionController::class, 'storePilihCourse'])->name('pilih_course.store');

    // Upload Pembayaran
    Route::get('/upload-bayar', [AdmissionController::class, 'showUploadBayar'])->name('upload_bayar');
    Route::post('/upload-bayar', [AdmissionController::class, 'storeUploadBayar'])->name('upload_bayar.store');

    // Lihat Status (🔥 ini yang penting)
    Route::get('/lihat-status', [AdmissionController::class, 'lihatStatus'])->name('lihat_status');

    // Komentar
    Route::post('/tambah-komentar', [AdmissionController::class, 'storeKomentar'])->name('komentar.store');

    // =======================
    // ADMIN
    // =======================
    Route::prefix('admin')
        ->middleware('can:is-admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

            Route::get('/pendaftar', [AdminDashboardController::class, 'pendaftar'])->name('pendaftar');
            Route::get('/pendaftar/{id}', [AdminDashboardController::class, 'showPendaftar'])->name('pendaftar.show');

            Route::post('/pendaftar/{id}/verify', [AdminDashboardController::class, 'verify'])->name('pendaftar.verify');

            Route::post('/pendaftar/{id}/validate-payment', [AdminDashboardController::class, 'validatePayment'])->name('pendaftar.validate_payment');

            Route::get('/kelola-data', [AdminDashboardController::class, 'kelolaData'])->name('kelola_data');

            Route::post('/kelola-data/course', [AdminDashboardController::class, 'storeCourse'])->name('course.store');
            Route::post('/kelola-data/period', [AdminDashboardController::class, 'storePeriod'])->name('period.store');
        });
});

// =======================
// FITUR TUTORIAL VIDEO
// =======================
Route::get('/tutorial-data', [TutorialController::class, 'getData']);
Route::post('/tutorial/view', [TutorialController::class, 'incrementView']);
Route::post('/tutorial/like', [TutorialController::class, 'toggleLike']);
Route::post('/tutorial/comment', [TutorialController::class, 'addComment']);