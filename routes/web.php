<?php

use App\Http\Controllers\Admin\AdmissionPathController as AdminAdmissionPathController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\InquiryController as AdminInquiryController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\SiteSettingController as AdminSiteSettingController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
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

    Route::middleware('role:admin,editor')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::resource('news', AdminNewsController::class)
                ->except(['show']);

            Route::resource('announcements', AdminAnnouncementController::class)
                ->except(['show'])
                ->parameters(['announcements' => 'announcement']);

            Route::resource('facilities', AdminFacilityController::class)
                ->except(['show'])
                ->parameters(['facilities' => 'facility']);
        });

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::resource('admission-paths', AdminAdmissionPathController::class)
                ->except(['show'])
                ->parameters(['admission-paths' => 'admissionPath']);

            Route::resource('study-programs', AdminStudyProgramController::class)
                ->except(['show'])
                ->parameters(['study-programs' => 'studyProgram']);

            Route::get('site-settings', [AdminSiteSettingController::class, 'edit'])
                ->name('site-settings.edit');
            Route::put('site-settings', [AdminSiteSettingController::class, 'update'])
                ->name('site-settings.update');

            Route::resource('users', AdminUserController::class)
                ->except(['show'])
                ->parameters(['users' => 'user']);

            Route::resource('inquiries', AdminInquiryController::class)
                ->only(['index', 'show', 'update', 'destroy'])
                ->parameters(['inquiries' => 'inquiry']);
        });
});
