<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\SeoLandingController;
use App\Http\Controllers\Public\SitemapController;
use App\Http\Controllers\Public\TutorListingController;
use App\Http\Controllers\Public\TutorProfileController;
use App\Http\Controllers\Student;
use App\Http\Controllers\Tutor;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

/*
 * Public tutor discovery — no authentication required.
 */
Route::get('/tutors', [TutorListingController::class, 'index'])->name('tutors.index');
Route::get('/tutors/{slug}', [TutorProfileController::class, 'show'])->name('tutors.show');

/*
 * SEO landing pages (keyword-rich, prefixed to avoid collisions) + sitemap.
 */
Route::get('/subject/{subject}', [SeoLandingController::class, 'subject'])->name('seo.subject');
Route::get('/city/{city}', [SeoLandingController::class, 'city'])->name('seo.city');
Route::get('/subject/{subject}/city/{city}', [SeoLandingController::class, 'subjectCity'])->name('seo.subject_city');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Complaints — any authenticated user (student or tutor) can raise one.
    Route::get('/complaints', [ComplaintController::class, 'index'])->name('complaints.index');
    Route::get('/complaints/create', [ComplaintController::class, 'create'])->name('complaints.create');
    Route::post('/complaints', [ComplaintController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('complaints.store');
});

/*
 * Student area — verified students send and track tuition requests.
 */
Route::middleware(['auth', 'verified', 'role:student'])
    ->prefix('my')
    ->name('student.')
    ->group(function () {
        Route::get('/dashboard', Student\DashboardController::class)->name('dashboard');

        Route::get('/saved', [Student\SavedTutorController::class, 'index'])->name('saved.index');
        Route::post('/saved/{slug}', [Student\SavedTutorController::class, 'toggle'])->name('saved.toggle');

        Route::get('/requests', [Student\TuitionRequestController::class, 'index'])->name('requests.index');
        Route::get('/tutors/{slug}/enquire', [Student\TuitionRequestController::class, 'create'])->name('requests.create');
        Route::post('/tutors/{slug}/enquire', [Student\TuitionRequestController::class, 'store'])
            ->middleware('throttle:6,1')
            ->name('requests.store');

        Route::get('/requests/{tuitionRequest}/review', [Student\ReviewController::class, 'create'])->name('reviews.create');
        Route::post('/requests/{tuitionRequest}/review', [Student\ReviewController::class, 'store'])
            ->middleware('throttle:10,1')
            ->name('reviews.store');
    });

/*
 * Tutor area — verified tutors only.
 */
Route::middleware(['auth', 'verified', 'role:tutor'])
    ->prefix('tutor')
    ->name('tutor.')
    ->group(function () {
        Route::get('/dashboard', Tutor\DashboardController::class)->name('dashboard');

        Route::get('/profile', [Tutor\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [Tutor\ProfileController::class, 'update'])->name('profile.update');

        Route::post('/documents', [Tutor\DocumentController::class, 'store'])->name('documents.store');
        Route::get('/documents/{document}', [Tutor\DocumentController::class, 'download'])->name('documents.download');
        Route::delete('/documents/{document}', [Tutor\DocumentController::class, 'destroy'])->name('documents.destroy');

        Route::get('/requests', [Tutor\RequestInboxController::class, 'index'])->name('requests.index');
        Route::get('/requests/{tuitionRequest}', [Tutor\RequestInboxController::class, 'show'])->name('requests.show');
        Route::patch('/requests/{tuitionRequest}', [Tutor\RequestInboxController::class, 'updateStatus'])->name('requests.update');
    });

/*
 * Admin-only helpers that live outside the Filament panel.
 */
Route::middleware(['auth', 'role:admin'])
    ->prefix('manage')
    ->name('admin.')
    ->group(function () {
        Route::get('/tutor-documents/{document}/download', [Admin\TutorDocumentController::class, 'download'])
            ->name('documents.download');
    });

require __DIR__.'/auth.php';
