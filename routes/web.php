<?php

use App\Http\Controllers\AdminEnrollmentApplicationController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentApplicationController;
use App\Http\Controllers\EnrollmentApplicationDocumentController;
use App\Http\Controllers\PortalAuthController;
use App\Http\Controllers\PsgcController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentPortalController;
use App\Http\Middleware\EnsureUserRole;
use Illuminate\Support\Facades\Route;

// Public Welcome Page
Route::get('/', fn () => view('welcome'));

// ==========================================
// PSGC THIRD-PARTY API ROUTES
// ==========================================
Route::prefix('psgc')
    ->name('psgc.')
    ->middleware('throttle:60,1')
    ->group(function () {

        Route::get('/provinces', [PsgcController::class, 'provinces'])
            ->name('provinces');

        Route::get('/provinces/{provinceCode}/cities', [PsgcController::class, 'cities'])
            ->whereNumber('provinceCode')
            ->name('cities');

        Route::get('/cities/{cityCode}/barangays', [PsgcController::class, 'barangays'])
            ->whereNumber('cityCode')
            ->name('barangays');
    });

// ==========================================
// AUTHENTICATION ROUTES
// ==========================================

// Password Reset
Route::get('/portal/forgot-password', [PortalAuthController::class, 'showLinkRequestForm'])
    ->name('password.request');

Route::post('/portal/forgot-password', [PortalAuthController::class, 'sendResetLinkEmail'])
    ->middleware('throttle:5,1')
    ->name('password.email');

Route::get('/portal/reset-password/{token}', [PortalAuthController::class, 'showResetForm'])
    ->name('password.reset');

Route::post('/portal/reset-password', [PortalAuthController::class, 'resetPassword'])
    ->middleware('throttle:5,1')
    ->name('password.update');

// Student Login
Route::get('/student/login', [PortalAuthController::class, 'showStudentLogin'])
    ->name('student.login');

Route::post('/student/login', [PortalAuthController::class, 'studentLogin'])
    ->middleware('throttle:5,1')
    ->name('student.login.submit');

// Admin Login
Route::get('/admin/login', [PortalAuthController::class, 'showAdminLogin'])
    ->name('admin.login');

Route::post('/admin/login', [PortalAuthController::class, 'adminLogin'])
    ->middleware('throttle:5,1')
    ->name('admin.login.submit');

// Student Registration
Route::get('/portal/register', [PortalAuthController::class, 'create'])
    ->name('portal.register');

Route::post('/portal/register', [PortalAuthController::class, 'register'])
    ->middleware('throttle:5,1')
    ->name('portal.register.submit');

Route::middleware(['auth', EnsureUserRole::class.':student'])->group(function () {
    Route::get('/student/password/change', [PortalAuthController::class, 'showPasswordChange'])
        ->name('student.password.change');

    Route::put('/student/password/change', [PortalAuthController::class, 'updatePassword'])
        ->name('student.password.update');
});

// Logout
Route::post('/portal/logout', [PortalAuthController::class, 'logout'])
    ->name('portal.logout');

// ==========================================
// PUBLIC ENROLLMENT APPLICATION & CATALOG
// ==========================================
Route::controller(EnrollmentApplicationController::class)->group(function () {
    Route::get('/enrollment', 'create')->name('enrollment.create');
    Route::get('/enrollment/status', 'status')->name('enrollment.status');
    Route::post('/enrollment/status', 'checkStatus')
        ->middleware('throttle:5,1')
        ->name('enrollment.status.lookup');
    Route::post('/enrollment/step/{step}', 'saveStep')
        ->whereNumber('step')
        ->name('enrollment.step');
    Route::post('/enrollment/submit', 'submit')->name('enrollment.submit');
    Route::post('/enrollment/cancel', 'cancel')->name('enrollment.cancel');
    Route::get('/enrollment/success/{application}', 'success')
        ->name('enrollment.success');
});

Route::get('/course-catalog', [CourseController::class, 'index'])
    ->name('catalog.courses.index');

// ==========================================
// STUDENT PORTAL (Protected)
// ==========================================
Route::middleware(['auth', 'portal.access', EnsureUserRole::class.':student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {
        Route::get('/dashboard', [StudentPortalController::class, 'index'])
            ->name('dashboard');

        Route::get('/profile/edit', [StudentPortalController::class, 'editProfile'])
            ->name('profile.edit');

        Route::put('/profile', [StudentPortalController::class, 'updateProfile'])
            ->name('profile.update');

        Route::get('/profile/photo', [StudentPortalController::class, 'profilePhoto'])
            ->name('profile.photo');

        Route::post('/profile/photo', [StudentPortalController::class, 'updateProfilePhoto'])
            ->name('profile.photo.update');

        Route::get('/enrollments/{enrollment}', [StudentPortalController::class, 'showEnrollment'])
            ->name('enrollments.show');
    });

// ==========================================
// ADMINISTRATOR PORTAL (Protected)
// ==========================================
Route::middleware(['auth', 'portal.access', EnsureUserRole::class.':admin'])
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Management Resources
        Route::resource('courses', CourseController::class);

        Route::post('/courses/{course}/archive', [CourseController::class, 'archive'])
            ->name('courses.archive');

        // Students Management
        Route::resource('students', StudentController::class)
            ->except(['create', 'store', 'destroy']);

        Route::post('/students/{student}/enroll', [StudentController::class, 'enroll'])
            ->name('students.enroll');

        Route::post('/students/{student}/enrollments/{enrollment}/courses/{course}/grade', [StudentController::class, 'updateEnrollmentGrade'])
            ->scopeBindings()
            ->name('students.enrollments.courses.update-grade');

        // Admin Enrollment Applications Management
        Route::get('/admin/enrollment-applications', [AdminEnrollmentApplicationController::class, 'index'])
            ->name('admin.enrollment-applications.index');

        Route::get('/admin/enrollment-applications/history', [AdminEnrollmentApplicationController::class, 'history'])
            ->name('admin.enrollment-applications.history');

        Route::get('/admin/enrollment-applications/{application}/edit', [AdminEnrollmentApplicationController::class, 'edit'])
            ->name('admin.enrollment-applications.edit');

        Route::get('/admin/enrollment-applications/{application}', [AdminEnrollmentApplicationController::class, 'show'])
            ->name('admin.enrollment-applications.show');

        Route::get('/admin/enrollment-applications/{application}/documents/{document}', [EnrollmentApplicationDocumentController::class, 'show'])
            ->scopeBindings()
            ->name('admin.enrollment-applications.documents.show');

        Route::patch('/admin/enrollment-applications/{application}', [AdminEnrollmentApplicationController::class, 'update'])
            ->name('admin.enrollment-applications.update');

        Route::post('/admin/enrollment-applications/{application}/process', [AdminEnrollmentApplicationController::class, 'process'])
            ->name('admin.enrollment-applications.process');

        Route::post('/admin/enrollment-applications/{application}/resend-email', [AdminEnrollmentApplicationController::class, 'resend'])
            ->name('admin.enrollment-applications.resend');
    });
