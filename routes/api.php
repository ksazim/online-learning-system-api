<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\Admin\AuthController;
use App\Http\Controllers\Api\Website\EnrollController;
use App\Http\Controllers\Api\Website\CourseController;
use App\Http\Controllers\Api\Website\StudentTestController;
use App\Http\Controllers\Api\Website\StudentClassController;
use App\Http\Controllers\Api\Common\SystemController;
use App\Http\Controllers\Api\Website\ContactController;
use App\Http\Controllers\Api\Website\DashboardController;

Route::get('/create-storage-link', function (Request $request) {
    try {
        Artisan::call('storage:link');
        return response()->json(['message' => 'Storage link created successfully'], 200);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

Route::post('/enroll', [EnrollController::class, 'store']);
Route::get('/one-time-login', [EnrollController::class, 'oneTimeLogin']);
Route::post('/student-tests', [StudentTestController::class, 'store']);
Route::post('/student-class-attendance', [StudentClassController::class, 'store'])->middleware('auth:sanctum');

Route::get('/course-list', [CourseController::class, 'list']);
Route::get('/course/{slug}', [CourseController::class, 'single']);
Route::get('/practice-attempts/{testId}', [CourseController::class, 'attempts'])->middleware('auth:sanctum');
Route::get('/course/{course_slug}/{test_slug}', [StudentTestController::class, 'getTest'])->middleware('auth:sanctum');
Route::post('/test-submission', [StudentTestController::class, 'submit'])->middleware('auth:sanctum');

// Admin
Route::post('/registration', [AuthController::class, 'registration']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/account-recovery', [AuthController::class, 'passwordReset']);
Route::get('/email-verification/{token}', [AuthController::class, 'verification']);
Route::get('/reset-password-email-verification', [AuthController::class, 'forgotPasswordEmailVerification']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/user', [AuthController::class, 'user'])->middleware('auth:sanctum');

Route::get('/system/students', [SystemController::class, 'students']);
Route::get('/system/courses', [SystemController::class, 'courses']);
Route::get('/system/instructors', [SystemController::class, 'instructors']);

Route::post('/contact', [ContactController::class, 'store']);

// Permissions
// Route::middleware(['auth:sanctum', 'role:subscriber_admin|super_admin']);
// Route::middleware(['auth:sanctum', 'permission:manage courses'])
//     ->group(function () {
//         // manage courses
//     });
// Route::middleware(['auth:sanctum', 'role:super_admin'])
//     ->group(function () {
//         // super admin APIs
//     });

// Route::middleware(['auth:sanctum', 'role:user'])
//     ->prefix('user')
//     ->group(base_path('routes/user.php'));

// Route::middleware(['auth:sanctum', 'role:subscriber_admin'])
//     ->prefix('admin')
//     ->group(base_path('routes/subscriber_admin.php'));

// Route::middleware(['auth:sanctum', 'role:super_admin'])
//     ->prefix('super')
//     ->group(base_path('routes/super_admin.php'));

Route::middleware(['auth:sanctum'])
    ->prefix('admin')
    ->group(base_path('routes/subscriber_admin.php'));

Route::prefix('dashboard')->middleware('auth:sanctum')->group(function () {
    Route::get('/courses', [CourseController::class, 'courses']);
    Route::get('/index', [DashboardController::class, 'dashboard']);
});

