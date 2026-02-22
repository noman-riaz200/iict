<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\FacultyController;
use App\Http\Controllers\Frontend\NoticeController;
use App\Http\Controllers\Frontend\EventController;
use App\Http\Controllers\Frontend\GalleryController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\AdmissionController;
use App\Http\Controllers\Frontend\NewsController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');

// About sub-pages
Route::get('/about/mission-vision', [AboutController::class, 'missionVision'])->name('about.mission-vision');
Route::get('/about/history', [AboutController::class, 'history'])->name('about.history');
Route::get('/about/infrastructure', [AboutController::class, 'infrastructure'])->name('about.infrastructure');

// Academic pages
Route::get('/undergraduate', [AboutController::class, 'undergraduate'])->name('undergraduate');
Route::get('/graduate', [AboutController::class, 'graduate'])->name('graduate');
Route::get('/phd', [AboutController::class, 'phd'])->name('phd');
Route::get('/research', [AboutController::class, 'research'])->name('research');

// People pages
Route::get('/director', [AboutController::class, 'director'])->name('director');
Route::get('/faculty-members', [AboutController::class, 'facultyMembers'])->name('faculty-members');
Route::get('/staff', [AboutController::class, 'staff'])->name('staff');

// Facilities pages
Route::get('/library', [AboutController::class, 'library'])->name('library');
Route::get('/computer-lab', [AboutController::class, 'computerLab'])->name('computer-lab');
Route::get('/hostel', [AboutController::class, 'hostel'])->name('hostel');

// Career page
Route::get('/career', [AboutController::class, 'career'])->name('career');
Route::get('/faculty', [FacultyController::class, 'index'])->name('faculty.index');
Route::get('/faculty/{slug}', [FacultyController::class, 'show'])->name('faculty.show');
Route::get('/notices', [NoticeController::class, 'index'])->name('notices.index');
Route::get('/notices/{slug}', [NoticeController::class, 'show'])->name('notices.show');
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{slug}', [EventController::class, 'show'])->name('events.show');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
Route::get('/news', [NewsController::class, 'index'])->name('news');
Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

// Admission Routes
Route::get('/admission', [AdmissionController::class, 'index'])->name('admission.index');
Route::get('/admission/programs', [AdmissionController::class, 'programs'])->name('admission.programs');
Route::get('/admission/apply/{slug}', [AdmissionController::class, 'apply'])->name('admission.apply');
Route::post('/admission/apply/{slug}', [AdmissionController::class, 'submitApplication'])->name('admission.submit');
Route::get('/admission/status', [AdmissionController::class, 'checkStatus'])->name('admission.status');
Route::post('/admission/status', [AdmissionController::class, 'checkStatus'])->name('admission.status.check');

// Admin Routes
require __DIR__.'/admin.php';
