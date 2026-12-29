<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminDocumentRequestController;
use App\Http\Controllers\AdminOfficialAvailabilityController;
use App\Http\Controllers\AdminResidentController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\OfficialController;
use App\Http\Controllers\PublicUploadController;
use App\Http\Controllers\ResidentAuthController;
use App\Http\Controllers\ResidentController;
use App\Http\Controllers\ResidentDashboardController;
use App\Http\Controllers\ResidentDocumentRequestController;
use App\Models\Announcement;
use App\Models\Official;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('home');
// });
Route::get('/', function () {
    $announcements = Announcement::where('is_published', true)
        ->latest()
        ->take(4)
        ->get();
    $officials = Official::query()
        ->with('availability')
        ->orderBy('id')
        ->get();

    return view('home', compact('announcements', 'officials'));
})->name('home');

Route::get('/announcements', function () {
    $announcements = Announcement::where('is_published', true)
        ->latest()
        ->get();

    return view('announcements.index', compact('announcements'));
})->name('announcements.index');

Route::get('/uploads/{collection}/{filename}', [PublicUploadController::class, 'show'])
    ->where('filename', '[A-Za-z0-9][A-Za-z0-9._-]*')
    ->name('uploads.show');

Route::get('/resident/register', [ResidentController::class, 'create'])
    ->name('residents.register');

Route::post('/resident/register', [ResidentController::class, 'store'])
    ->name('residents.store');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminController::class, 'login'])
        ->name('login');

    Route::post('/login', [AdminController::class, 'authenticate'])
        ->name('authenticate');
    Route::middleware('auth:admin')->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        Route::post('/logout', [AdminController::class, 'logout'])
            ->name('logout');

        Route::get('/announcements', [AnnouncementController::class, 'index'])
            ->name('announcements.index');

        Route::get('/announcements/create', [AnnouncementController::class, 'create'])
            ->name('announcements.create');

        Route::post('/announcements', [AnnouncementController::class, 'store'])
            ->name('announcements.store');

        Route::get('/announcements/{announcement}/edit', [AnnouncementController::class, 'edit'])
            ->name('announcements.edit');

        Route::put('/announcements/{announcement}', [AnnouncementController::class, 'update'])
            ->name('announcements.update');

        Route::put('/officials/{official}/availability', [AdminOfficialAvailabilityController::class, 'update'])
            ->name('officials.availability.update');

        Route::resource('officials', OfficialController::class)
            ->except(['show']);

        Route::get('/document-requests', [AdminDocumentRequestController::class, 'index'])
            ->name('document-requests.index');
        Route::get('/residents', [AdminResidentController::class, 'index'])
            ->name('residents.index');
        Route::patch('/document-requests/{documentRequest}/status', [AdminDocumentRequestController::class, 'updateStatus'])
            ->name('document-requests.update-status');
        Route::post('/residents/{id}/approve', [AdminController::class, 'approveResident'])
            ->name('residents.approve');

        Route::post('/residents/{resident}/reject', [AdminController::class, 'rejectResident'])
            ->name('residents.reject');

    });

});
// Resident Authentication
Route::prefix('resident')->name('resident.')->group(function () {

    Route::middleware('guest:resident')->group(function () {
        Route::get('/login', [ResidentAuthController::class, 'login'])
            ->name('login');

        Route::post('/login', [ResidentAuthController::class, 'authenticate'])
            ->name('authenticate');
    });

    Route::middleware('auth:resident')->group(function () {
        Route::get('/dashboard', [ResidentDashboardController::class, 'index'])
            ->name('dashboard');
        Route::get('/requests', [ResidentDocumentRequestController::class, 'index'])
            ->name('requests.index');
        Route::get('/requests/create', [ResidentDocumentRequestController::class, 'create'])
            ->name('requests.create');
        Route::post('/requests', [ResidentDocumentRequestController::class, 'store'])
            ->name('requests.store');
        Route::post('/logout', [ResidentAuthController::class, 'logout'])
            ->name('logout');
    });

});
