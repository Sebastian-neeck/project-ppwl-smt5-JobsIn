<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HRDController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ProfileController;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Job routes (public)
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{id}', [JobController::class, 'show'])->name('jobs.show');

// Protected routes (require auth)
Route::middleware(['auth'])->group(function () {
    // Applicant routes
    Route::post('/jobs/{id}/apply', [JobController::class, 'apply'])->name('jobs.apply');
    Route::get('/jobs/{id}/apply/confirmation', [JobController::class, 'confirmation'])->name('jobs.apply.confirmation');
    Route::get('/my-applications', [JobController::class, 'myApplications'])->name('jobs.my-applications');
    Route::get('/download-resume/{id}', [JobController::class, 'downloadResume'])->name('download.resume');
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.update.password');
    Route::post('/profile/resume', [ProfileController::class, 'uploadResume'])->name('profile.upload.resume');
});

// HRD routes (require auth + role:hrd)
Route::prefix('hrd')->group(function () {
    Route::get('/dashboard', [HRDController::class, 'dashboard'])
        ->middleware(['auth', 'role:hrd'])
        ->name('hrd.dashboard');
    
    Route::get('/jobs', [HRDController::class, 'jobs'])
        ->middleware(['auth', 'role:hrd'])
        ->name('hrd.jobs');
    
    Route::get('/jobs/create', [HRDController::class, 'createJob'])
        ->middleware(['auth', 'role:hrd'])
        ->name('hrd.jobs.create');
    
    Route::post('/jobs', [HRDController::class, 'storeJob'])
        ->middleware(['auth', 'role:hrd'])
        ->name('hrd.jobs.store');
    
    Route::get('/jobs/{id}/edit', [HRDController::class, 'editJob'])
        ->middleware(['auth', 'role:hrd'])
        ->name('hrd.jobs.edit');
    
    Route::put('/jobs/{id}', [HRDController::class, 'updateJob'])
        ->middleware(['auth', 'role:hrd'])
        ->name('hrd.jobs.update');
    
    Route::delete('/jobs/{id}', [HRDController::class, 'deleteJob'])
        ->middleware(['auth', 'role:hrd'])
        ->name('hrd.jobs.delete');
    
    Route::get('/applications', [HRDController::class, 'applications'])
        ->middleware(['auth', 'role:hrd'])
        ->name('hrd.applications');
    
    Route::put('/applications/{id}/status', [HRDController::class, 'updateApplicationStatus'])
        ->middleware(['auth', 'role:hrd'])
        ->name('hrd.applications.update-status');
    
    // Interview Management
    Route::post('/applications/{id}/schedule-interview', [HRDController::class, 'interviewSchedule'])
        ->middleware(['auth', 'role:hrd'])
        ->name('hrd.interview.schedule');
    
    Route::post('/applications/{id}/update-interview-result', [HRDController::class, 'updateInterviewResult'])
        ->middleware(['auth', 'role:hrd'])
        ->name('hrd.interview.update-result');
    
    // HRD Company Profile (optional)
    Route::get('/company-profile', [HRDController::class, 'companyProfile'])
        ->middleware(['auth', 'role:hrd'])
        ->name('hrd.company-profile');
    
    Route::put('/company-profile', [HRDController::class, 'updateCompanyProfile'])
        ->middleware(['auth', 'role:hrd'])
        ->name('hrd.company-profile.update');
});

// Admin routes (require auth + role:admin)
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->middleware(['auth', 'role:admin'])
        ->name('admin.dashboard');
    
    Route::get('/users', [AdminController::class, 'users'])
        ->middleware(['auth', 'role:admin'])
        ->name('admin.users');
    
    Route::put('/users/{id}/role', [AdminController::class, 'updateUserRole'])
        ->middleware(['auth', 'role:admin'])
        ->name('admin.users.update-role');
    
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])
        ->middleware(['auth', 'role:admin'])
        ->name('admin.users.delete');
    
    Route::get('/jobs', [AdminController::class, 'jobs'])
        ->middleware(['auth', 'role:admin'])
        ->name('admin.jobs');
    
    Route::put('/jobs/{id}/status', [AdminController::class, 'updateJobStatus'])
        ->middleware(['auth', 'role:admin'])
        ->name('admin.jobs.update-status');
    
    Route::delete('/jobs/{id}', [AdminController::class, 'deleteJob'])
        ->middleware(['auth', 'role:admin'])
        ->name('admin.jobs.delete');
});

// Public pages
Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Custom Error Page Fallback
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});