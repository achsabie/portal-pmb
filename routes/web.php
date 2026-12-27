<?php

use App\Http\Controllers\Admin\AdmissionPathController as AdminAdmissionPathController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InquiryController as AdminInquiryController;
use App\Http\Controllers\AdmissionPathController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\StudyProgramController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/jalur-seleksi', [AdmissionPathController::class, 'index'])->name('admission-paths.index');
Route::get('/jalur-seleksi/{admissionPath:slug}', [AdmissionPathController::class, 'show'])->name('admission-paths.show');

Route::get('/form-minat', [InquiryController::class, 'create'])->name('inquiries.create');
Route::post('/form-minat', [InquiryController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('inquiries.store');

Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{news:slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/pengumuman/{announcement:slug}', [AnnouncementController::class, 'show'])->name('announcements.show');

Route::get('/program-studi', [StudyProgramController::class, 'index'])->name('study-programs.index');
Route::get('/fasilitas', [FacilityController::class, 'index'])->name('facilities.index');

Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store'])->name('login.store');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/admin', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::resource('admission-paths', AdminAdmissionPathController::class)
                ->except(['show'])
                ->parameters(['admission-paths' => 'admissionPath']);

            Route::resource('inquiries', AdminInquiryController::class)
                ->only(['index', 'show', 'update', 'destroy'])
                ->parameters(['inquiries' => 'inquiry']);
        });
});
