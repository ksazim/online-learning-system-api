<?php
use App\Http\Controllers\Api\Admin\CourseController;
use App\Http\Controllers\Api\Admin\CourseCurriculumController;
use App\Http\Controllers\Api\Admin\CourseClassController;
use App\Http\Controllers\Api\Admin\CategoryController;
use App\Http\Controllers\Api\Admin\CourseClassContentController;
use App\Http\Controllers\Api\Admin\TestContentController;
use App\Http\Controllers\Api\Admin\EnrollmentController;
use App\Http\Controllers\Api\Admin\InstructorController;
use App\Http\Controllers\Api\Admin\StudentController;
use App\Http\Controllers\Api\Admin\ContactController;
use App\Http\Controllers\Api\Admin\SetupController;
use App\Http\Controllers\Api\Admin\ProfileController;

Route::get('/course-list', [CourseController::class, 'list']);
Route::post('/course-create', [CourseController::class, 'store']);
Route::put('/course-update/{id}', [CourseController::class, 'update']);
Route::delete('/course-delete/{id}', [CourseController::class, 'destroy']);

Route::get('/course-curriculum-list/{course_id}', [CourseCurriculumController::class, 'list']);
Route::post('/course-curriculum-create', [CourseCurriculumController::class, 'store']);
Route::put('/course-curriculum-update/{id}', [CourseCurriculumController::class, 'update']);
Route::delete('/course-curriculum-delete/{id}', [CourseCurriculumController::class, 'destroy']);

Route::get('/course-class-list/{course_id}', [CourseClassController::class, 'list']);
Route::post('/course-class-create', [CourseClassController::class, 'store']);
Route::put('/course-class-update/{id}', [CourseClassController::class, 'update']);
Route::delete('/course-class-delete/{id}', [CourseClassController::class, 'destroy']);

Route::get('/course-class-content-list/{course_id}', [CourseClassContentController::class, 'list']);
Route::post('/course-class-content-create', [CourseClassContentController::class, 'store']);
Route::put('/course-class-content-update/{content_id}', [CourseClassContentController::class, 'update']);
Route::delete('/course-class-content-delete/{id}', [CourseClassContentController::class, 'destroy']);

Route::post('/course-test-questions-create', [TestContentController::class, 'store']);
Route::put('/course-test-questions-update/{test_id}', [TestContentController::class, 'update']);


Route::get('/course-category-list', [CategoryController::class, 'list']);

Route::get('/enrollments', [EnrollmentController::class, 'list']);
Route::post('/enrollments-create', [EnrollmentController::class, 'store']);
Route::put('/enrollments/{id}', [EnrollmentController::class, 'update']);
Route::delete('/enrollments-delete/{id}', [EnrollmentController::class, 'destroy']);
Route::put('/enrollments/{id}/payment', [EnrollmentController::class, 'payment']);

Route::get('/instructors', [InstructorController::class, 'list']);
Route::post('/instructor-create', [InstructorController::class, 'store']);
Route::put('/instructor-update/{id}', [InstructorController::class, 'update']);
Route::delete('/instructor-delete/{id}', [InstructorController::class, 'destroy']);

Route::get('/students', [StudentController::class, 'list']);
Route::get('/students/{id}', [StudentController::class, 'show']);
Route::delete('/students/{id}', [StudentController::class, 'destroy']);
Route::put('/enrollments/{id}/status', [StudentController::class, 'updateEnrollmentStatus']);

Route::get('/contacts', [ContactController::class, 'list']);
Route::get('/contacts/{id}', [ContactController::class, 'show']);
Route::delete('/contacts/{id}', [ContactController::class, 'destroy']);

Route::get('/setup', [SetupController::class, 'show']);
Route::post('/setup', [SetupController::class, 'store']);
Route::delete('/setup/image', [SetupController::class, 'deleteImage']);

Route::post('/user/profile', [ProfileController::class, 'update']);
Route::delete('/user/profile/image', [ProfileController::class, 'deleteProfileImage']);