<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\NoticeController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\FacultyController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\PageContentController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\ApplicationController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

// Admin Authentication Routes
Route::get('/admin/login', [AuthController::class, 'login'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'authenticate'])->name('admin.login.submit');

// Protected Admin Routes
Route::middleware(['admin'])->group(function () {
    // Dashboard
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    
    // Logout
    Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');
    
    // Change Password
    Route::get('/admin/change-password', [AuthController::class, 'showChangePassword'])->name('admin.change-password');
    Route::post('/admin/change-password', [AuthController::class, 'updatePassword'])->name('admin.change-password.update');
    
    // News Management
    Route::resource('/admin/news', NewsController::class)->names('admin.news');
    
    // Notice Management
    Route::resource('/admin/notices', NoticeController::class)->names('admin.notices');
    
    // Event Management
    Route::resource('/admin/events', EventController::class)->names('admin.events');
    
    // Faculty Management
    Route::resource('/admin/faculty', FacultyController::class)->names('admin.faculty');
    
    // Gallery Management
    Route::resource('/admin/gallery', GalleryController::class)->names('admin.gallery');
    
    // Slider Management
    Route::resource('/admin/sliders', SliderController::class)->names('admin.sliders');
    
    // Page Content Management
    Route::resource('/admin/pages', PageContentController::class)->names('admin.pages');
    
    // Program Management
    Route::resource('/admin/programs', ProgramController::class)->names('admin.programs');
    
    // Application Management
    Route::get('/admin/applications', [ApplicationController::class, 'index'])->name('admin.applications.index');
    Route::get('/admin/applications/{id}', [ApplicationController::class, 'show'])->name('admin.applications.show');
    Route::put('/admin/applications/{id}/status', [ApplicationController::class, 'updateStatus'])->name('admin.applications.updateStatus');
    Route::delete('/admin/applications/{id}', [ApplicationController::class, 'destroy'])->name('admin.applications.destroy');
    Route::get('/admin/applications/export', [ApplicationController::class, 'export'])->name('admin.applications.export');
});
