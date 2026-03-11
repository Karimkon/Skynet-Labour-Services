<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Jobs
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');
Route::post('/jobs/{job}/apply', [JobController::class, 'apply'])->name('jobs.apply');

// Book Staff
Route::get('/book-staff', [BookingController::class, 'create'])->name('book-staff');
Route::post('/book-staff', [BookingController::class, 'store'])->name('book-staff.store');

// Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

// Static pages
Route::view('/about', 'about')->name('about');
Route::view('/services', 'services')->name('services');
Route::view('/why-us', 'why-us')->name('why-us');

// ─── Admin ────────────────────────────────────────────────────────────────────
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminJobController;
use App\Http\Controllers\Admin\AdminApplicationController;
use App\Http\Controllers\Admin\AdminBookingController;
use App\Http\Controllers\Admin\AdminContactController;

Route::get('/admin/login',  [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout',[AdminAuthController::class, 'logout'])->name('admin.logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', fn() => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('jobs', AdminJobController::class)->except(['show']);
    Route::patch('jobs/{job}/toggle', [AdminJobController::class, 'toggle'])->name('jobs.toggle');

    Route::get('applications',                           [AdminApplicationController::class, 'index'])->name('applications.index');
    Route::get('applications/{application}',             [AdminApplicationController::class, 'show'])->name('applications.show');
    Route::patch('applications/{application}/status',    [AdminApplicationController::class, 'updateStatus'])->name('applications.status');

    Route::get('bookings',                         [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('bookings/{booking}',               [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::patch('bookings/{booking}/status',      [AdminBookingController::class, 'updateStatus'])->name('bookings.status');

    Route::get('contacts',              [AdminContactController::class, 'index'])->name('contacts.index');
    Route::get('contacts/{message}',    [AdminContactController::class, 'show'])->name('contacts.show');
    Route::delete('contacts/{message}', [AdminContactController::class, 'destroy'])->name('contacts.destroy');
});
